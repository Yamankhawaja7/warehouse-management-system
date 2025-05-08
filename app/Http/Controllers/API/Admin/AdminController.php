<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Enum;
use App\Enums\AdminRole;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{

private function authorizeSuperAdmin()
{
    $admin = auth('admin')->user();

    if (!$admin || $admin->role !== 'SuperAdmin' || !$admin->is_fixed) {
        return abort(403, 'غير مصرح لك بالوصول.');
    }
}


public function index()
{
    $this->authorizeSuperAdmin();

    $admins = Admin::where('is_fixed', false)->get();
    return response()->json($admins);
}

public function store(Request $request)
{
    $this->authorizeSuperAdmin();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:admins',
        'phone' => 'required|string|unique:admins',
        'password' => 'required|string|min:6',
        'role' => ['required', Rule::in(['WarehouseManager', 'ShippingManager','SalesManeger'])],
    ]);

    $admin = Admin::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'status' => true,
        'is_fixed' => false,
    ]);

    return response()->json(['message' => 'تم إنشاء المسؤول بنجاح.', 'admin' => $admin], 201);
}

public function update(Request $request, $id)
{
    $this->authorizeSuperAdmin();

    $admin = Admin::findOrFail($id);

    if ($admin->is_fixed) {
        abort(403, 'لا يمكن تعديل السوبر أدمن.');
    }

    $request->validate([
        'name' => 'sometimes|string|max:255',
        'email' => ['sometimes', 'email', Rule::unique('admins')->ignore($admin->id)],
        'phone' => ['sometimes', 'string', Rule::unique('admins')->ignore($admin->id)],
        'role' => ['sometimes', Rule::in(['WarehouseManager', 'ShippingManager'])],
        'status' => 'sometimes|boolean',
    ]);

    $admin->update($request->all());

    return response()->json(['message' => 'تم تحديث بيانات المسؤول.', 'admin' => $admin]);
}

public function destroy($id)
{
    $this->authorizeSuperAdmin();

    $admin = Admin::findOrFail($id);

    if ($admin->is_fixed) {
        abort(403, 'لا يمكن حذف السوبر أدمن.');
    }

    $admin->delete();

    return response()->json(['message' => 'تم حذف المسؤول.']);
}
}
