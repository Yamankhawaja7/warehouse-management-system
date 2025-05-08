<?php

namespace App\Http\Controllers\API\Admin\SalesManeger;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SalesController extends Controller
{
    public function __construct()
    {
        auth()->shouldUse('admin');

    }


    private function authorizeSalesManager()
    {
        $admin = auth('admin')->user();

        if (!$admin || $admin->role !== 'SalesManeger') {
            abort(403, 'غير مصرح لك بالوصول.');
        }
    }

    public function showAllCustomers()
    {
        $this->authorizeSalesManager();
        $customers = User::with(['saleInvoices.items.product'])->get();

        return response()->json($customers);
    }


    public function showInvoice($id)
    {
        $this->authorizeSalesManager();

        $invoice = SaleInvoice::with('user', 'items.product')->find($id);

        if (!$invoice) {
            return response()->json(['message' => 'الفاتورة غير موجودة'], 404);
        }

        return response()->json($invoice);
    }

    public function updateInvoiceStatus(Request $request, $id)
    {
        $this->authorizeSalesManager();

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,paid,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $invoice = SaleInvoice::find($id);

        if (!$invoice) {
            return response()->json(['message' => 'الفاتورة غير موجودة'], 404);
        }

        $invoice->update(['status' => $request->status]);

        return response()->json(['message' => 'تم تحديث حالة الفاتورة بنجاح']);
    }


    public function applyDiscount(Request $request, $id)
    {
        $this->authorizeSalesManager();

        $validator = Validator::make($request->all(), [
            'discount' => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $invoice = SaleInvoice::find($id);

        if (!$invoice) {
            return response()->json(['message' => 'الفاتورة غير موجودة'], 404);
        }

        $discountAmount = ($invoice->total * $request->discount) / 100;
        $newTotal = $invoice->total - $discountAmount;

        $invoice->update(['total' => $newTotal]);

        return response()->json(['message' => 'تم تطبيق الخصم بنجاح', 'new_total' => $newTotal]);
    }


    public function store(Request $request)
    {
        $this->authorizeSalesManager();

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        DB::beginTransaction();
        try {
            $invoice = SaleInvoice::create([
                'user_id' => $request->user_id,
                'total' => 0,
                'status' => 'pending',
            ]);

            $total = 0;
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $lineTotal = $product->price * $item['quantity'];

                SaleInvoiceItem::create([
                    'sale_invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'total' => $lineTotal,
                ]);

                $total += $lineTotal;
            }

            $invoice->update(['total' => $total]);

            DB::commit();
            return response()->json($invoice->load('items.product'), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'فشل في إنشاء الفاتورة'], 500);
        }
    }

    public function destroyInvoice($id)
    {
        $this->authorizeSalesManager();
        $invoice = SaleInvoice::find($id);

        if (!$invoice) {
            return response()->json(['message' => 'الفاتورة غير موجودة'], 404);
        }

        $invoice->items()->delete();
        $invoice->delete();

        return response()->json(['message' => 'تم حذف الفاتورة بنجاح']);
    }

    public function exportInvoiceToExcel($invoiceId)
    {
        $invoice = SaleInvoice::with('items.product', 'user')->find($invoiceId);

        if (!$invoice) {
            return response()->json(['message' => 'الفاتورة غير موجودة.'], 404);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // عنوان الفاتورة
        $sheet->setCellValue('A1', 'فاتورة بيع');
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // معلومات الفاتورة
        $sheet->setCellValue('A2', 'رقم الفاتورة:');
        $sheet->setCellValue('B2', $invoice->id);
        $sheet->setCellValue('A3', 'التاريخ:');
        $sheet->setCellValue('B3', $invoice->created_at);
        $sheet->setCellValue('A4', 'الزبون:');
        $sheet->setCellValue('B4', $invoice->user->name);
        $sheet->setCellValue('A5', 'الإجمالي:');
        $sheet->setCellValue('B5', $invoice->total);

        // رؤوس الأعمدة
        $sheet->setCellValue('A7', 'المنتج');
        $sheet->setCellValue('B7', 'الكمية');
        $sheet->setCellValue('C7', 'السعر');
        $sheet->setCellValue('D7', 'الإجمالي');

        // تنسيق الرؤوس
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD9E1F2'],
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle('A7:D7')->applyFromArray($headerStyle);

        // تعبئة البيانات
        $row = 8;
        foreach ($invoice->items as $item) {
            $sheet->setCellValue("A$row", $item->product->name);
            $sheet->setCellValue("B$row", $item->quantity);
            $sheet->setCellValue("C$row", $item->price);
            $sheet->setCellValue("D$row", $item->total);

            // تنسيق حدود كل صف
            $sheet->getStyle("A$row:D$row")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $row++;
        }

        // توسيع الأعمدة تلقائيًا
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'invoice_' . $invoice->id . '.xlsx';

        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }
}
