<?php

namespace App\Http\Controllers\API\Admin\WarehouseMangerTools;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function __construct()
    {
        auth()->shouldUse('admin');

    }


    private function authorizeWarehouseManager()
    {
        $admin = auth('admin')->user();

        if (!$admin || $admin->role !== 'WarehouseManager') {
            abort(403, 'غير مصرح لك بالوصول.');
        }
    }

    public function store(Request $request)
    {
        $this->authorizeWarehouseManager();
        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
            'unit' => 'required|in:Kg,L,Piece',
            'price' => 'required|numeric',
            'cost' => 'required|numeric',
            'batch_no' => 'required|string',
            'serial_no' => 'required|string',
            'expiry_date' => 'required|date',
            'barcode' => 'required|string',
            'img_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'warehouses' => 'required|array',
            'warehouses.*.warehouse_id' => 'required|exists:warehouses,id',
            'warehouses.*.stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $imgPath = null;
        if ($request->hasFile('img_url')) {
            $imgPath = $request->file('img_url')->store('product_images', 'public');
        }

        $product = Product::create([
            'product_name' => $request->product_name,
            'unit' => $request->unit,
            'price' => $request->price,
            'cost' => $request->cost,
            'batch_no' => $request->batch_no,
            'serial_no' => $request->serial_no,
            'expiry_date' => $request->expiry_date,
            'barcode' => $request->barcode,
            'img_url' => $imgPath,
            'category_id' => $request->category_id,
        ]);

        $syncData = [];
        foreach ($request->warehouses as $warehouse) {
            $syncData[$warehouse['warehouse_id']] = ['stock' => $warehouse['stock']];
        }
        $product->warehouses()->sync($syncData);

        return response()->json($product->load(['category', 'warehouses']), 201);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWarehouseManager();

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'product_name' => 'sometimes|string|max:255',
            'unit' => 'sometimes|in:Kg,L,Piece',
            'price' => 'sometimes|numeric',
            'cost' => 'sometimes|numeric',
            'batch_no' => 'sometimes|string',
            'serial_no' => 'sometimes|string',
            'expiry_date' => 'sometimes|date',
            'barcode' => 'sometimes|string',
            'img_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'sometimes|exists:categories,id',
            'warehouses' => 'sometimes|array',
            'warehouses.*.warehouse_id' => 'required_with:warehouses|exists:warehouses,id',
            'warehouses.*.stock' => 'required_with:warehouses|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        if ($request->hasFile('img_url')) {

            if ($product->img_url && Storage::disk('public')->exists($product->img_url)) {
                Storage::disk('public')->delete($product->img_url);
            }
            $imgPath = $request->file('img_url')->store('product_images', 'public');
            $product->img_url = $imgPath;
        }

        $product->update($request->except(['img_url', 'warehouses']));

        if ($request->has('warehouses')) {
            $syncData = [];
            foreach ($request->warehouses as $warehouse) {
                $syncData[$warehouse['warehouse_id']] = ['stock' => $warehouse['stock']];
            }
            $product->warehouses()->sync($syncData);
        }

        return response()->json($product->load(['category', 'warehouses']), 200);
    }

    public function destroy($id)
    {
        $this->authorizeWarehouseManager();

        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        if ($product->img_url && Storage::disk('public')->exists($product->img_url)) {
            Storage::disk('public')->delete($product->img_url);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'warehouses'])->find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    public function index()
    {
        $products = Product::with(['category', 'warehouses'])->get();
        return response()->json($products);
    }
}
