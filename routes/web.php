<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Public routes
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Auth routes
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Registration routes (opsional)
    if (Route::has('register')) {
        Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [RegisterController::class, 'register']);
    }
    
    // Password reset routes
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
    
    Route::get('/reset-password/{token}', function ($token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');
});

// Logout route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes (hanya untuk yang sudah login)
Route::middleware(['auth'])->group(function () {
    
    // ============ DASHBOARD ROUTES ============
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // ============ CONTRACT ROUTES ============
    // Contracts resource route
    Route::resource('contracts', ContractController::class);
    
    // Additional contract routes
    Route::get('/contracts/export', [ContractController::class, 'export'])
        ->name('contracts.export');
    
    Route::get('/contracts/statistics', [ContractController::class, 'statistics'])
        ->name('contracts.statistics');
    
    Route::get('/contracts/expiring-soon', [ContractController::class, 'expiringSoon'])
        ->name('contracts.expiring-soon');
    
    Route::post('/contracts/{contract}/renew', [ContractController::class, 'renew'])
        ->name('contracts.renew');
    
    Route::post('/contracts/{contract}/send-notification', [ContractController::class, 'sendNotification'])
        ->name('contracts.send-notification');
    
    Route::post('/contracts/bulk/notification', [ContractController::class, 'bulkNotification'])
        ->name('contracts.bulk-notification');
    
    Route::post('/contracts/{contract}/update-status', [ContractController::class, 'updateStatus'])
        ->name('contracts.update-status');
    
    Route::post('/contracts/{contract}/terminate', [ContractController::class, 'terminate'])
        ->name('contracts.terminate');
    
    Route::post('/contracts/bulk-actions', [ContractController::class, 'bulkActions'])
        ->name('contracts.bulk-actions');
    
    // ============ REPORTS ROUTES ============
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    
    Route::get('/dashboard/grace-period', [DashboardController::class, 'gracePeriodReport'])
        ->name('dashboard.grace-period');
    
    // ============ NOTIFICATION ROUTES ============
    Route::prefix('notifications')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/{notification}/mark-read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.mark-read');
        Route::post('/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    });
});

// Fallback untuk route yang tidak ditemukan
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});