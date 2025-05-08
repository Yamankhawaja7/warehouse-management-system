<?php

namespace App\Http\Controllers\API\Admin\WarehouseMangerTools;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Shelf;
use Illuminate\Http\Request;

class InventoryPlacementController extends Controller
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

    public function placeProduct(Request $request)
    {

        $this->authorizeWarehouseManager();

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'shelf_id' => 'required|exists:shelves,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $shelf = Shelf::findOrFail($request->shelf_id);

        $product->shelves()->syncWithoutDetaching([
            $shelf->id => ['quantity' => $request->quantity]
        ]);

        return response()->json(['message' => 'Product placed on shelf successfully']);
    }

    public function getShelfProducts($shelfId)
    {

        $this->authorizeWarehouseManager();

        $shelf = Shelf::with('products')->find($shelfId);
        if (!$shelf) return response()->json(['message' => 'Shelf not found'], 404);
        return response()->json($shelf->products);
    }

    public function getProductLocations($productId)
    {

        $this->authorizeWarehouseManager();

        $product = Product::with('shelves.zone.warehouse')->find($productId);
        if (!$product) return response()->json(['message' => 'Product not found'], 404);
        return response()->json($product->shelves);
    }
}