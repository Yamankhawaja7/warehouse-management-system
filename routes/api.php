<?php

use App\Http\Controllers\API\Admin\AdminAuthController;
use App\Http\Controllers\API\Admin\AdminController;
use App\Http\Controllers\API\Admin\SalesManeger\SalesController;
use App\Http\Controllers\API\Admin\WarehouseMangerTools\CategoryController;
use App\Http\Controllers\API\Admin\WarehouseMangerTools\InventoryPlacementController;
use App\Http\Controllers\API\Admin\WarehouseMangerTools\ProductController;
use App\Http\Controllers\API\Admin\WarehouseMangerTools\ShelfController;
use App\Http\Controllers\API\Admin\WarehouseMangerTools\WarehouseController;
use App\Http\Controllers\API\Admin\WarehouseMangerTools\ZoneController;
use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Auth\ProfileController;
use App\Http\Controllers\API\client\CustomerController;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('auth')->group(function () {

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'me']);
    });
});
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:api')->post('/logout', [AuthController::class, 'logout']);
});

Route::prefix('profile')->middleware('auth:api')->group(function () {
    Route::put('/', [ProfileController::class, 'updateProfile']);
    Route::put('/password', [ProfileController::class, 'updatePassword']);
});
 Route::prefix('warehouse')->middleware('auth:api')->group(function () {
    Route::get('/', [WarehouseController::class, 'index']);
    Route::get('/{id}', [WarehouseController::class, 'show']);

});

Route::prefix('category')->middleware('auth:api')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/{id}', [CategoryController::class, 'show']);

});


//warehouse manger
Route::prefix('admin/category')->middleware(['auth:admin'])->group(function () {
    Route::post('/', [CategoryController::class, 'store']);
    Route::put('/{id}', [CategoryController::class, 'update']);
    Route::delete('/{id}', [CategoryController::class, 'destroy']);
});


//warehouse manger
Route::prefix('admin/warehouse')->middleware(['auth:admin'])->group(function () {
    Route::post('/', [WarehouseController::class, 'add_warehouse']);
    Route::put('/{id}', [WarehouseController::class, 'update']);
    Route::delete('/{id}', [WarehouseController::class, 'destroy']);
});



Route::prefix('product')->middleware('auth:api')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/{id}', [ProductController::class, 'show']);

});


//warehouse manger
Route::prefix('admin/product')->middleware(['auth:admin'])->group(function () {
    Route::post('/', [ProductController::class, 'store']);
    Route::put('/{id}', [ProductController::class, 'update']);
    Route::delete('/{id}', [ProductController::class, 'destroy']);
});

Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    // Zones Routes
    Route::get('zones', [ZoneController::class, 'index']);
    Route::post('zones', [ZoneController::class, 'store']);
    Route::get('zones/{id}', [ZoneController::class, 'show']);
    Route::put('zones/{id}', [ZoneController::class, 'update']);
    Route::delete('zones/{id}', [ZoneController::class, 'destroy']);

    // Shelves Routes
    Route::get('shelves', [ShelfController::class, 'index']);
    Route::post('shelves', [ShelfController::class, 'store']);
    Route::get('shelves/{id}', [ShelfController::class, 'show']);
    Route::put('shelves/{id}', [ShelfController::class, 'update']);
    Route::delete('shelves/{id}', [ShelfController::class, 'destroy']);

    // Inventory Placement Routes
    Route::post('inventory/place', [InventoryPlacementController::class, 'placeProduct']);
    Route::get('inventory/shelf/{shelfId}/products', [InventoryPlacementController::class, 'getShelfProducts']);
    Route::get('inventory/product/{productId}/locations', [InventoryPlacementController::class, 'getProductLocations']);
});








Route::prefix('admin')->group(function () {

    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware('auth:admin')->group(function () {

        Route::post('/logout', [AdminAuthController::class, 'logout']);

        Route::get('/me', [AdminAuthController::class, 'me']);


        //super admin
        Route::get('/admins', [AdminController::class, 'index']);
        Route::post('/admins', [AdminController::class, 'store']);
        Route::put('/admins/{id}', [AdminController::class, 'update']);
        Route::delete('/admins/{id}', [AdminController::class, 'destroy']);
    });

});






// اضافة الى بوست مان اللي تحت




Route::middleware(['auth:admin'])->group(function () {
    Route::get('sales/customers', [SalesController::class, 'showAllCustomers']);

    Route::get('sales/invoice/{id}', [SalesController::class, 'showInvoice']);

    Route::put('sales/invoice/{id}/status', [SalesController::class, 'updateInvoiceStatus']);

    Route::put('sales/invoice/{id}/discount', [SalesController::class, 'applyDiscount']);

    Route::post('sales/invoice', [SalesController::class, 'store']);

    Route::delete('sales/invoice/{id}', [SalesController::class, 'destroyInvoice']);
    Route::get('sales/invoice/{invoiceId}/export', [SalesController::class, 'exportInvoiceToExcel']);


});





















Route::middleware('auth:api')->group(function () {
    Route::post('cart/add', [CustomerController::class, 'addToCart']);
    Route::get('cart', [CustomerController::class, 'viewCart']);
    Route::post('checkout', [CustomerController::class, 'checkout']);
    Route::get('invoices', [CustomerController::class, 'showInvoices']);


        // تصدير الفاتورة إلى Excel
        Route::get('sales/invoice/{invoiceId}/export', [SalesController::class, 'exportInvoiceToExcel']);
});
