<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/test-password', function() {
    $user = \App\Models\User::find(1);
    dd([
        'email' => $user->email,
        'role_id' => $user->role_id,
        'password_check' => \Illuminate\Support\Facades\Hash::check('password', $user->password),
        'password_hash' => $user->password,
    ]);
});

// Root → redirect to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Stock Transactions — all authenticated users
    Route::middleware(['role:Admin,Manager,Staff'])
         ->resource('stock-transactions', StockTransactionController::class);

    // Products, Categories, Suppliers, Warehouses — Admin and Manager
    Route::middleware(['role:Admin,Manager'])->group(function () {
        Route::resource('products',   ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('suppliers',  SupplierController::class);
        Route::resource('warehouses', WarehouseController::class);
        // Reports — Admin and Manager
        Route::middleware(['auth', 'role:Admin,Manager'])
            ->prefix('reports')
            ->name('reports.')
            ->group(function () {
                Route::get('/inventory',     [App\Http\Controllers\ReportController::class, 'inventory'])
                    ->name('inventory');
                Route::get('/low-stock',     [App\Http\Controllers\ReportController::class, 'lowStock'])
                    ->name('low-stock');
                Route::get('/stock-movement',[App\Http\Controllers\ReportController::class, 'stockMovement'])
                    ->name('stock-movement');
     });
    });

    // Admin only
    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('logs', [ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('logs/{activityLog}', [ActivityLogController::class, 'show'])->name('logs.show');
    });
});

require __DIR__.'/auth.php';