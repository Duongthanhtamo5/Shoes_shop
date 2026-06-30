<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\SystemLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Client\Profile\ProfileController;
use App\Http\Controllers\Client\CheckoutController;

// =========================================================================
// 🌐 ĐƯỜNG DẪN PUBLIC / CLIENT (Khách hàng & Hệ thống Đăng nhập chung)
// =========================================================================
Route::get('/', [\App\Http\Controllers\Client\HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.handle');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/system-logs', [SystemLogController::class, 'index'])->name('system_logs.index');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.handle');

Route::get('/products/{id}', [\App\Http\Controllers\Client\HomeController::class, 'detail'])->name('products.detail');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::post('/add', [\App\Http\Controllers\Client\CartController::class, 'add'])->name('add');
    Route::get('/', [\App\Http\Controllers\Client\CartController::class, 'index'])->name('index');
    Route::post('/update-quantity', [\App\Http\Controllers\Client\CartController::class, 'updateQuantity'])->name('updateQuantity');
});

Route::middleware(['auth'])->group(function () {
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
   Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

    // Nằm bên trong Route::middleware(['auth'])->group(function () { ... })
Route::get('/order/history', [CheckoutController::class, 'history'])->name('order.history');
Route::get('/order/history/{id}', [CheckoutController::class, 'historyDetail'])->name('order.historyDetail');
});








// =========================================================================
// 👑 KHU VỰC QUẢN TRỊ ADMIN (Được bảo vệ nghiêm ngặt bằng 'admin.auth')
// =========================================================================
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {

    // 📊 Dashboard Thống kê
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 🚩 ĐÂY LÀ VỊ TRÍ ĐỔI MẬT KHẨU CỦA ADMIN
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('admin.change_password');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('admin.change_password.handle');
    // 📋 Phân hệ Báo cáo thống kê
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/revenue', [ReportController::class, 'revenueReport'])->name('revenue');
    });
    // 👥 Quản lý khách hàng
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');

    // 👟 Phân hệ Quản lý Sản phẩm
    Route::prefix('products')
        ->controller(ProductController::class)
        ->name('products.')
        ->middleware('auth')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create','create')->name('create');
            Route::post('/','store')->name('store');
            Route::delete('/{id}', ['destroy'])->name('destroy');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
        });

    // 🏷️ Phân hệ Quản lý Thương hiệu
    Route::prefix('brands')
        ->controller(BrandController::class)
        ->name('brands.')
        ->group(function(){
            Route::get('/','index')->name('index');
            Route::post('/store', 'store')->name('store');
        });

    // 📏 Phân hệ Quản lý Kích cỡ (Size)
    Route::prefix('sizes')
        ->controller(SizeController::class)
        ->name('sizes.')
        ->group(function(){
            Route::get('/','index')->name('index');
            Route::post('/update-prices', 'updatePrices')->name('update_prices');
        });

    // 📦 Phân hệ Quản lý Đơn hàng
    Route::prefix('orders')->name('orders.')
        ->controller(OrderController::class)
        ->group(function() {
            Route::get('/', 'index')->name('index');
            Route::post('/{id}/update-status', 'updateStatus')->name('updateStatus');
            Route::get('/{id}/detail', 'detail')->name('detail');
        });

    // 📥📤 Phân hệ Quản lý Kho (Nhập kho / Xuất kho gộp chung giao diện)
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/import', [InventoryController::class, 'createImport'])->name('import.create');
        Route::post('/import', [InventoryController::class, 'storeImport'])->name('import.store');

        Route::get('/export', [InventoryController::class, 'createExport'])->name('export.create');
        Route::post('/export', [InventoryController::class, 'storeExport'])->name('export.store');
        Route::get('/export-history', [InventoryController::class, 'history'])->name('export.history');


        Route::get('/import-history-ajax', [InventoryController::class, 'getImportHistoryAjax'])->name('import_history_ajax');
    });




    Route::get('/categories', function() {
        $categories = \Illuminate\Support\Facades\DB::table('categories')->get();
        return view('admin.categories.index', compact('categories'));
    })->name('categories.index');

    // 2. THÊM MỚI: Tuyến đường POST để hứng dữ liệu khi bấm nút "Lưu danh mục"
    Route::post('/categories', function(\Illuminate\Http\Request $request) {
        // Validate dữ liệu đầu vào cơ bản
        $request->validate([
            'name' => 'required|string|max:150',
        ]);

        $name = $request->input('name');

        // Tự động tạo slug từ tên danh mục (Ví dụ: "Giày Chạy Bộ" -> "giay-chay-bo")
        $slug = \Illuminate\Support\Str::slug($name);

        // Tiến hành insert trực tiếp vào bảng categories trong database bằng Query Builder
        \Illuminate\Support\Facades\DB::table('categories')->insert([
            'name'       => $name,
            'slug'       => $slug,
            'parent_id'  => $request->input('parent_id') ?: null, // Nếu trống thì để null (danh mục gốc)
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Lưu thành công thì quay lại trang danh sách kèm thông báo xanh rực rỡ
        return redirect()->route('admin.categories.index')->with('success', 'Thêm danh mục sản phẩm mới thành công!');
    })->name('categories.store');



});
