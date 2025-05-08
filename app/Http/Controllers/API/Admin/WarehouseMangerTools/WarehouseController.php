<?php

namespace App\Http\Controllers\API\Admin\WarehouseMangerTools;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WarehouseController extends Controller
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

    public function add_warehouse(Request $request)
    {
        $this->authorizeWarehouseManager();

        $validator = Validator::make($request->all(), [
            'warehouse_name' => 'required|string|max:255',
            'warehouse_location' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $warehouse = Warehouse::create([
            'warehouse_name' => $request->warehouse_name,
            'warehouse_location' => $request->warehouse_location,
        ]);

        return response()->json($warehouse, 201);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWarehouseManager();

        $warehouse = Warehouse::find($id);

        if (!$warehouse) {
            return response()->json(['message' => 'Warehouse not found'], 404);
        }

        $request->validate([
            'warehouse_name' => 'sometimes|string|max:255',
            'warehouse_location' => 'sometimes|string|max:255',
        ]);

        $warehouse->update($request->all());

        return response()->json($warehouse, 200);
    }

    public function destroy($id)
    {
        $this->authorizeWarehouseManager();

        $warehouse = Warehouse::find($id);

        if (!$warehouse) {
            return response()->json(['message' => 'Warehouse not found'], 404);
        }

        $warehouse->delete();

        return response()->json(['message' => 'Warehouse deleted successfully']);
    }

    public function show($id)
    {
        $warehouse = Warehouse::find($id);

        if (!$warehouse) {
            return response()->json(['message' => 'Warehouse not found'], 404);
        }

        return response()->json($warehouse);
    }

    public function index()
    {

        $warehouses = Warehouse::all();
        return response()->json($warehouses);
    }

    public function categories($warehouseId)
{
    $warehouse = Warehouse::findOrFail($warehouseId);

    $categories = $warehouse->products()
        ->with('category')
        ->get()
        ->pluck('category')
        ->unique('id')
        ->values();

    return response()->json($categories);
}





}
