<?php

namespace App\Http\Controllers\API\Admin\WarehouseMangerTools;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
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

    public function index()
    {
        $this->authorizeWarehouseManager();

        return response()->json(Zone::with('warehouse')->get());
    }

    public function store(Request $request)
    {
        $this->authorizeWarehouseManager();

        $request->validate([
            'name' => 'required|string|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        $zone = Zone::create($request->only('name', 'warehouse_id'));
        return response()->json($zone, 201);
    }

    public function show($id)
    {
        $this->authorizeWarehouseManager();

        $zone = Zone::with('warehouse')->find($id);
        if (!$zone) return response()->json(['message' => 'Zone not found'], 404);
        return response()->json($zone);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWarehouseManager();

        $zone = Zone::find($id);
        if (!$zone) return response()->json(['message' => 'Zone not found'], 404);

        $zone->update($request->only('name'));
        return response()->json($zone);
    }

    public function destroy($id)
    {
        $this->authorizeWarehouseManager();

        $zone = Zone::find($id);
        if (!$zone) return response()->json(['message' => 'Zone not found'], 404);
        $zone->delete();
        return response()->json(['message' => 'Zone deleted']);
    }
}