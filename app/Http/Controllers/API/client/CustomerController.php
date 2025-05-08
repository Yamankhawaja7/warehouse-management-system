<?php

namespace App\Http\Controllers\API\client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = auth()->user();

        $cartItem = Cart::where('user_id', $user->id)->where('product_id', $request->product_id)->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json(['message' => 'تم إضافة المنتج إلى العربة بنجاح']);
    }

    public function viewCart()
    {
        $user = auth()->user();
        $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'عربة التسوق فارغة.'], 400);
        }

        return response()->json($cartItems);
    }

    public function checkout()
    {
        $user = auth()->user();

        $cartItems = Cart::where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'عربة التسوق فارغة.'], 400);
        }

        DB::beginTransaction();

        try {
            $invoice = SaleInvoice::create([
                'user_id' => $user->id,
                'total' => 0,
                'status' => 'pending',
            ]);

            $total = 0;

            foreach ($cartItems as $item) {
                $product = Product::find($item->product_id);
                $lineTotal = $product->price * $item->quantity;

                SaleInvoiceItem::create([
                    'sale_invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                    'total' => $lineTotal,
                ]);

                $total += $lineTotal;
            }

            $invoice->update(['total' => $total]);

            $cartItems->each->delete();

            DB::commit();

            return response()->json($invoice->load('items.product'), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'فشل في إتمام عملية الشراء.'], 500);
        }
    }

    public function showInvoices()
    {
        $user = auth()->user();
        $invoices = SaleInvoice::with('items.product')->where('user_id', $user->id)->get();

        return response()->json($invoices);
    }
}
