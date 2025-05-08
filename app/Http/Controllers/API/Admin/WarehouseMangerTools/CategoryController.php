<?php

namespace App\Http\Controllers\API\Admin\WarehouseMangerTools;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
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
        $categories = Category::all();
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $this->authorizeWarehouseManager();
        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string|max:255',
            'category_photo'=> 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        $imgPath = null;
        if ($request->hasFile('category_photo')) {
            $imgPath = $request->file('category_photo')->store('category_images', 'public');
        }

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $category = Category::create($request->all());
        return response()->json($category, 201);
    }

    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return response()->json($category);
    }

    public function update(Request $request, $id)
    {

        $this->authorizeWarehouseManager();
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->update($request->all());
        return response()->json($category);
    }

    public function destroy($id)
    {
        $this->authorizeWarehouseManager();
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->delete();
        return response()->json(['message' => 'Category deleted successfully']);
    }
}
