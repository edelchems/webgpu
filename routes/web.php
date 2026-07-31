<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\Operator\BusinessUnitController as OperatorBusinessUnitController;
use App\Http\Controllers\Admin\MainBannerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BusinessFieldController;
use App\Http\Controllers\Operator\UnitProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Operator\ShopSettingController;
use App\Http\Controllers\Admin\BusinessUnitTypeController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Operator\OrderController as OperatorOrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\Operator\CashierController;
use App\Http\Controllers\Operator\StaffController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Operator\MaterialRequestController;
use App\Http\Controllers\Ketua\GugusFinanceController;
use App\Http\Controllers\CheckShipmentController;
use App\Http\Controllers\Operator\StoreDeliverySettingController;



// Halaman Login Khusus (Stand-alone Page)
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/product/{slug}/{name?}', [HomeController::class, 'showProduct'])->name('product.show');
Route::get('/search', [HomeController::class, 'search'])->name('products.search');

Route::get('/toko/{unit}/{slug?}', [ShopController::class, 'show'])->name('shop.show');


Route::middleware(['auth'])->group(function () {
    Route::post('/shipment/check-rates', [CheckShipmentController::class, 'checkRates'])
        ->name('shipment.checkRates');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/dashboard/kasir', [DashboardController::class, 'kasirDashboard'])->name('dashboard.kasir');
    Route::get('/dashboard/kasir/transactions', [DashboardController::class, 'kasirTransactions'])->name('kasir.transactions');

    // Rute Pengaturan Akun
    Route::get('/settings', [ProfileController::class, 'edit'])->name('settings.edit');
    Route::patch('/settings/profile', [ProfileController::class, 'updateProfile'])->name('settings.profile.update');
    Route::patch('/settings/password', [ProfileController::class, 'updatePassword'])->name('settings.password.update');

    Route::resource('addresses', AddressController::class)->only(['store', 'update', 'destroy']);
    Route::patch('addresses/{address}/set-primary', [AddressController::class, 'setPrimary'])->name('addresses.set-primary');


    //cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    //checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/check-location', [CheckoutController::class, 'checkLocation'])->name('checkout.check-location');

    //orders
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/settings/address/create', [AddressController::class, 'addresseCreate'])->name('settings.addresses.create');
    Route::post('/settings/address/log-map', [AddressController::class, 'logMapUsage'])->name('addresses.log_map');

    // Route untuk mengubah status pesanan menjadi Selesai oleh pembeli
    Route::put('/orders/{order}/complete', [OrderController::class, 'markAsCompleted'])->name('orders.complete');

    // Route untuk menyimpan ulasan
    Route::post('/orders/{order}/reviews', [ReviewController::class, 'store'])->name('reviews.store');



    /// Rute untuk Kasir (POS)
    Route::get('/pos', [PosController::class, 'welcomepos'])->name('pos.welcomepos');
    Route::get('/pos/{unit}', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/orders/{order}/checkout', [PosController::class, 'checkoutProcess'])->name('pos.orders.checkout');
    Route::delete('/pos/orders/{order}/rollback', [PosController::class, 'rollbackOrder'])->name('pos.orders.rollback');

    Route::post('/pos/orders/offline', [PosController::class, 'storeOfflineOrder'])->name('pos.orders.offline');
    Route::get('/pos/orders/{order}/print', [PosController::class, 'printReceipt'])->name('pos.orders.print');

    // --- RUTE DRAF KASIR OFFLINE ---
    Route::delete('/pos/orders/{order}/delete-draft', [PosController::class, 'deleteDraft']);



    Route::middleware('ajax')->group(function () {
        Route::get('/pos/{unit}/api/orders', [PosController::class, 'apiOrders'])->name('pos.api.orders');
        Route::get('/pos/api/{unit}/products', [PosController::class, 'apiProducts'])->name('pos.api.products');


        Route::get('/pos/api/{unit}/drafts', [PosController::class, 'getDrafts'])->name('pos.api.drafts');

        Route::get('/pos/api/customers/search', [PosController::class, 'searchCustomers']);

        Route::get('/pos/api/units/{unit}/offline-orders', [PosController::class, 'getOfflineOrders'])->name('pos.api.offline_orders');

        Route::get('/pos/api/units/{unit}/service-items', [PosController::class, 'getServiceItems']);
        Route::post('/pos/api/order-items/{itemId}/assign-staff', [PosController::class, 'assignStaffToItem']);
    });
});


// Rute untuk Admin SAJA (Bisa tambah user, hapus produk, dll)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{id}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::patch('/users/{id}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');


    // Rute Unit Usaha
    Route::get('/business-units', [BusinessUnitController::class, 'index'])->name('business-units.index');
    Route::get('/business-units/create', [BusinessUnitController::class, 'create'])->name('business-units.create');
    Route::post('/business-units', [BusinessUnitController::class, 'store'])->name('business-units.store');
    Route::get('/business-units/{id}/edit', [BusinessUnitController::class, 'edit'])->name('business-units.edit');
    Route::put('/business-units/{id}', [BusinessUnitController::class, 'update'])->name('business-units.update');
    Route::get('/business-units/{id}/operators', [BusinessUnitController::class, 'manageOperators'])->name('business-units.operators');
    Route::patch('/business-units/{id}/operators', [BusinessUnitController::class, 'assignOperators'])->name('business-units.assign-operators');
    Route::patch('/business-units/{id}/toggle', [BusinessUnitController::class, 'toggleStatus'])->name('business-units.toggleStatus');


    Route::get('/main-banners', [MainBannerController::class, 'index'])->name('main-banners.index');
    Route::post('/main-banners/upload', [MainBannerController::class, 'uploadAJAX'])->name('main-banners.upload');
    Route::patch('/main-banners/{id}/update', [MainBannerController::class, 'updateData'])->name('main-banners.update');
    Route::post('/main-banners/reorder', [MainBannerController::class, 'reorder'])->name('main-banners.reorder');
    Route::delete('/main-banners/{id}', [MainBannerController::class, 'destroy'])->name('main-banners.destroy');

    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
        // Rute Kategori
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Rute Bidang Usaha
        Route::get('/business-fields', [BusinessFieldController::class, 'index'])->name('business-fields.index');
        Route::post('/business-fields', [BusinessFieldController::class, 'store'])->name('business-fields.store');
        Route::put('/business-fields/{id}', [BusinessFieldController::class, 'update'])->name('business-fields.update');
        Route::delete('/business-fields/{id}', [BusinessFieldController::class, 'destroy'])->name('business-fields.destroy');

        Route::resource('business-unit-types', BusinessUnitTypeController::class)->except(['show']);


        // Pastikan ini ada di dalam group Route Admin Anda
        Route::resource('payment-methods', PaymentMethodController::class)->except(['create', 'show', 'edit']);
    });
});



//role operator bisa akses dashboard, kelola unit usaha, dan kelola website (upload banner, edit konten, dll)

Route::middleware(['auth', 'role:operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorBusinessUnitController::class, 'index'])->name('dashboard');
    Route::get('/business-units', [OperatorBusinessUnitController::class, 'index'])->name('business-units.index');

    // Rute Kelola Website
    Route::get('/business-units/{id}/website', [OperatorBusinessUnitController::class, 'editWebsite'])->name('business-units.website');
    Route::put('/business-units/{id}/website', [OperatorBusinessUnitController::class, 'updateWebsite'])->name('business-units.update-website');
    Route::delete('/business-units/banners/{id}', [OperatorBusinessUnitController::class, 'destroyBanner'])->name('business-units.destroy-banner');

    Route::post('/business-units/{id}/banners/upload', [OperatorBusinessUnitController::class, 'uploadBannerAJAX'])->name('business-units.upload-banner-ajax');


    // Pastikan ini berada dalam grup middleware untuk Operator
    // Rute Produk yang terikat pada Unit Usaha spesifik
    Route::prefix('business-units/{unit}')->name('units.')->group(function () {
        Route::get('/products', [UnitProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [UnitProductController::class, 'create'])->name('products.create');
        Route::post('/products', [UnitProductController::class, 'store'])->name('products.store');
        Route::patch('/products/{product}/status', [UnitProductController::class, 'updateStatus'])->name('products.status');


        // TAMBAHKAN 2 RUTE INI UNTUK MANAJEMEN VARIASI
        Route::get('/products/{product}/variations', [UnitProductController::class, 'variations'])->name('products.variations');
        Route::put('/products/{product}/variations', [UnitProductController::class, 'updateVariations'])->name('products.variations.update');

        // TAMBAHKAN 2 RUTE INI UNTUK EDIT PRODUK UTAMA
        Route::get('/products/{product}/edit', [UnitProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [UnitProductController::class, 'update'])->name('products.update');
    });

    Route::get('/shop/{unit}/settings', [ShopSettingController::class, 'edit'])->name('shop.settings');
    Route::put('/shop/{unit}/settings', [ShopSettingController::class, 'update'])->name('shop.settings.update');

    // Halaman daftar permintaan harga
    Route::get('/units/{unit}/quotations', [OperatorBusinessUnitController::class, 'quotationIndex'])
        ->name('units.quotations.index');

    // Proses penyimpanan harga fix
    Route::put('/units/{unit}/quotations/{cart}', [OperatorBusinessUnitController::class, 'quotationConfirm'])
        ->name('units.quotations.confirm');

    // Route Manajemen Pesanan oleh Operator
    Route::get('/units/{unit}/orders', [OperatorOrderController::class, 'index'])->name('units.orders.index');
    Route::get('/units/{unit}/orders/{order}', [OperatorOrderController::class, 'show'])->name('units.orders.show');
    Route::put('/units/{unit}/orders/{order}/status', [OperatorOrderController::class, 'updateStatus'])->name('units.orders.status');


    Route::get('/units/{unit}/pos', [PosController::class, 'index'])->name('units.pos.index');
    Route::post('/units/{unit}/pos/checkout', [PosController::class, 'store'])->name('units.pos.store');


    Route::get('/units/{unit}/cashiers', [CashierController::class, 'index'])->name('units.cashiers.index');
    Route::post('/units/{unit}/cashiers', [CashierController::class, 'store'])->name('units.cashiers.store');
    Route::delete('/units/{unit}/cashiers/{user}', [CashierController::class, 'destroy'])->name('units.cashiers.destroy');

    // Manajemen Staf Lapangan oleh Operator
    Route::get('/units/{unit}/staff', [StaffController::class, 'index'])->name('units.staff.index');
    Route::post('/units/{unit}/staff', [StaffController::class, 'store'])->name('units.staff.store');
    Route::delete('/units/{unit}/staff/{id}', [StaffController::class, 'destroy'])->name('units.staff.destroy');

    Route::prefix('{unit}')->group(function () {
        Route::post('material-requests/{id}/setToDraft', [MaterialRequestController::class, 'setToDraft'])->name('material-requests.setToDraft');

        Route::post('material-requests/{id}/submit', [MaterialRequestController::class, 'submit'])
            ->name('material-requests.submit');

        Route::resource('material-requests', MaterialRequestController::class)
            ->only(['index', 'show', 'edit', 'create', 'store', 'update', 'destroy'])
            ->names([
                'index'  => 'material-requests.index',
                'show'   => 'material-requests.show',
                'edit'   => 'material-requests.edit',
                'create' => 'material-requests.create',
                'store'  => 'material-requests.store',
                'update' => 'material-requests.update',
                'destroy' => 'material-requests.destroy',
            ]);
    });

    Route::get('/master-materials/search', [MaterialRequestController::class, 'searchMasterMaterial'])
        ->name('master-materials.search');

    Route::post('/master-materials/ajax-store', [MaterialRequestController::class, 'storeMasterMaterialAjax'])
        ->name('master-materials.ajax-store');


    // Route Keuangan Unit Usaha
    Route::prefix('{unit}')->group(function () {
        Route::get('/finance', [App\Http\Controllers\Operator\UnitFinanceController::class, 'index'])->name('finance.index');
        Route::post('/finance/income', [App\Http\Controllers\Operator\UnitFinanceController::class, 'storeIncome'])->name('finance.income');
        Route::post('/finance/expense', [App\Http\Controllers\Operator\UnitFinanceController::class, 'storeExpense'])->name('finance.expense');
        Route::post('/finance/repay', [App\Http\Controllers\Operator\UnitFinanceController::class, 'repayInduk'])->name('finance.repay');
    });

    Route::put('/business-units/{id}/delivery-settings', [StoreDeliverySettingController::class, 'update'])->name('business-unit.delivery.update');
});

Route::prefix('ketua')->middleware(['auth', 'chairman.active'])->group(function () {
    // Semua route di dalam sini sekarang hanya bisa dibuka oleh Ketua Aktif
    Route::get('/kas-induk', [GugusFinanceController::class, 'index'])->name('ketua.gugus-finance.index');
    Route::post('/kas-induk/add', [GugusFinanceController::class, 'addFunds'])->name('ketua.gugus-finance.add');
    Route::post('/kas-induk/adjust', [GugusFinanceController::class, 'adjustBalance'])->name('ketua.gugus-finance.adjust');


    Route::get('/pengajuan-bahan', [App\Http\Controllers\Ketua\MaterialRequestController::class, 'index'])->name('ketua.material-requests.index');
    Route::get('/pengajuan-bahan/{id}', [App\Http\Controllers\Ketua\MaterialRequestController::class, 'show'])->name('ketua.material-requests.show');
    Route::post('/pengajuan-bahan/{id}/approve', [App\Http\Controllers\Ketua\MaterialRequestController::class, 'approve'])->name('ketua.material-requests.approve');

    Route::get('/kas-unit', [App\Http\Controllers\Ketua\UnitFinanceController::class, 'index'])->name('ketua.unit-finance.index');
    Route::get('/kas-unit/{id}', [App\Http\Controllers\Ketua\UnitFinanceController::class, 'show'])->name('ketua.unit-finance.show');
});


Route::get('/auth/google/redirect', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/home', function () {
    return redirect('/');
});
