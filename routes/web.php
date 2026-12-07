<?php

use Illuminate\Support\Facades\Route;
 
// ── Customer routes (publik, tanpa auth) ──
Route::middleware(['throttle:60,1'])->group(function () {
 
    // Halaman menu — ?table=1
    Route::get('/menu', [App\Http\Controllers\MenuController::class, 'index'])
         ->name('menu.index');
 
    // Submit order
    Route::post('/order', [App\Http\Controllers\OrderController::class, 'store'])
         ->name('order.store')
         ->middleware('throttle:20,1'); // max 20 order per menit per IP
    
    Route::post('/api/orders/status-batch', [App\Http\Controllers\OrderController::class, 'statusBatch'])
        ->middleware('throttle:30,1')
        ->name('api.orders.status-batch');
 
    // Halaman sukses
    Route::get('/order/{orderNumber}/success', [App\Http\Controllers\OrderController::class, 'success'])
        ->name('order.success')
        ->middleware('signed');
});
 
// ── Payment routes ──
Route::prefix('payment')->group(function () {
    // Webhook Midtrans — tidak pakai CSRF (tambahkan ke VerifyCsrfToken $except)
    Route::post('/callback', [App\Http\Controllers\PaymentController::class, 'callback'])
         ->name('payment.callback')
         ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
});
 
// ── Admin routes ──
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth — ganti guest:admin jadi guest saja
    Route::middleware('guest')->group(function () {
        Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login'])
            ->middleware('throttle:10,1');
    });



    Route::post('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    // Protected — ganti role:admin|kasir dulu, nanti tambah spatie setelah jalan
    Route::middleware(['auth'])->group(function () {

        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
             ->name('dashboard');

        Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

        
        Route::get('/orders/pending', function () {
            return \App\Models\Order::with(['table', 'items'])
                ->whereNotIn('status', ['completed', 'cancelled', 'served'])
                ->orderByDesc('created_at')
                ->limit(50)
                ->get();
        })->name('orders.pending'); 

        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/',           [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('index');
            Route::get('/{order}',    [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('show');
            Route::patch('/{order}/status',          [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('status');
            Route::patch('/{order}/confirm-payment', [App\Http\Controllers\Admin\OrderController::class, 'confirmPayment'])->name('confirm-payment');
            Route::get('/{order}/print',             [App\Http\Controllers\Admin\OrderController::class, 'print'])->name('print');
        });

        Route::resource('menu', App\Http\Controllers\Admin\MenuController::class);
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::patch('categories/{category}/toggle', [App\Http\Controllers\Admin\CategoryController::class, 'toggle'])
            ->name('categories.toggle');

        Route::prefix('tables')->name('tables.')->group(function () {
            Route::get('/',    [App\Http\Controllers\Admin\TableController::class, 'index'])->name('index');
            Route::post('/',   [App\Http\Controllers\Admin\TableController::class, 'store'])->name('store');
            Route::delete('/{table}', [App\Http\Controllers\Admin\TableController::class, 'destroy'])->name('destroy');
            Route::post('/{table}/regenerate-qr', [App\Http\Controllers\Admin\TableController::class, 'regenerateQr'])->name('regenerate-qr');
        });

        Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    });
});

