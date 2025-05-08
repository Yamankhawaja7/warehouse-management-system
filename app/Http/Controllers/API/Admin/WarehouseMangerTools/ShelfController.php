<?php

namespace App\Http\Controllers\API\Admin\WarehouseMangerTools;


use App\Http\Controllers\Controller;
use App\Models\Shelf;
use Illuminate\Http\Request;

class ShelfController extends Controller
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

        return response()->json(Shelf::with('zone')->get());
    }

    public function store(Request $request)
    {
        $this->authorizeWarehouseManager();

        $request->validate([
            'code' => 'required|string|max:255',
            'zone_id' => 'required|exists:zones,id',
        ]);

        $shelf = Shelf::create($request->only('code', 'zone_id'));
        return response()->json($shelf, 201);
    }

    public function show($id)
    {
        $this->authorizeWarehouseManager();

        $shelf = Shelf::with('zone')->find($id);
        if (!$shelf) return response()->json(['message' => 'Shelf not found'], 404);
        return response()->json($shelf);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWarehouseManager();

        $shelf = Shelf::find($id);
        if (!$shelf) return response()->json(['message' => 'Shelf not found'], 404);

        $shelf->update($request->only('code'));
        return response()->json($shelf);
    }

    public function destroy($id)
    {
        $this->authorizeWarehouseManager();

        $shelf = Shelf::find($id);
        if (!$shelf) return response()->json(['message' => 'Shelf not found'], 404);
        $shelf->delete();
        return response()->json(['message' => 'Shelf deleted']);
    }
}