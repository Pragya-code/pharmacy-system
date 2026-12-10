<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedicineController;
use Illuminate\Support\Facades\Auth;

// Root page
Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    if ($user === null) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'owner' => redirect()->route('owner.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'delivery' => redirect()->route('delivery.dashboard'),
        'customer' => redirect()->route('customer.dashboard'),
        default => abort(403),
    };
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Owner dashboard
    Route::middleware('role:owner')->group(function () {
        Route::view('/owner/dashboard', 'dashboards.owner')
            ->name('owner.dashboard');
    });

    // Staff dashboard
    Route::middleware('role:staff')->group(function () {
        Route::view('/staff/dashboard', 'dashboards.staff')
            ->name('staff.dashboard');
    });

    // Delivery dashboard
    Route::middleware('role:delivery')->group(function () {
        Route::view('/delivery/dashboard', 'dashboards.delivery')
            ->name('delivery.dashboard');
    });

    // Customer dashboard
    Route::middleware('role:customer')->group(function () {
        Route::view('/customer/dashboard', 'dashboards.customer')
            ->name('customer.dashboard');
    });

    // Medicine Catalogue: owner and staff only
    Route::middleware('role:owner,staff')->group(function () {
        Route::resource('medicines', MedicineController::class);
    });
});
