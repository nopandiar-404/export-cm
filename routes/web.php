<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/grace-period', [DashboardController::class, 'gracePeriodReport'])->name('dashboard.grace-period');
Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');

// ============ CONTRACT ROUTES ============
// IMPORTANT: Export routes MUST come before resource route to avoid conflicts
Route::get('/contracts/export', [ContractController::class, 'export'])
    ->name('contracts.export');
Route::get('/contracts/statistics', [ContractController::class, 'statistics'])
    ->name('contracts.statistics');
Route::get('/contracts/expiring-soon', [ContractController::class, 'expiringSoon'])
    ->name('contracts.expiring-soon');

// Resource route
Route::resource('contracts', ContractController::class);

// Additional contract routes
Route::post('/contracts/{contract}/update-status', [ContractController::class, 'updateStatus'])
    ->name('contracts.update-status');
Route::post('/contracts/{contract}/renew', [ContractController::class, 'renew'])
    ->name('contracts.renew');
Route::post('/contracts/{contract}/terminate', [ContractController::class, 'terminate'])
    ->name('contracts.terminate');
Route::post('/contracts/bulk-actions', [ContractController::class, 'bulkActions'])
    ->name('contracts.bulk-actions');
Route::get('/clients/{client}/contracts', [ContractController::class, 'getByClient'])
    ->name('contracts.by-client');
Route::post('/contracts/check-number', [ContractController::class, 'checkContractNumber'])
    ->name('contracts.check-number');

// ============ CLIENT ROUTES ============
// IMPORTANT: Export route MUST come before resource route to avoid conflicts
Route::get('/clients/export', [ClientController::class, 'export'])
    ->name('clients.export');

// Resource route
Route::resource('clients', ClientController::class);

Route::get('/contracts/export', [ContractController::class, 'export'])->name('contracts.export');

Route::post('/contracts/export', [ContractsExportController::class, 'export'])
    ->name('contracts.export');

Route::get('/export/check/{id}', [ContractsExportController::class, 'checkExport'])
    ->name('export.check');

Route::get('/export/download/{id}', [ContractsExportController::class, 'downloadExport'])
    ->name('export.download');

Route::delete('/export/cancel/{id}', [ContractsExportController::class, 'cancelExport'])
    ->name('export.cancel');

// Additional client routes
Route::post('/clients/bulk-actions', [ClientController::class, 'bulkActions'])
    ->name('clients.bulk-actions');
Route::get('/clients/{client}/details', [ClientController::class, 'getClientDetails'])
    ->name('clients.details');

// Route untuk export kontrak (GET)
Route::get('contracts/export', [ContractController::class, 'export'])->name('contracts.export');

// Optional: route preview export (jika ingin dipanggil via AJAX)
Route::get('contracts/preview-export', [ContractController::class, 'previewExport'])->name('contracts.previewExport');

// Notification Routes
Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/{notification}/mark-read', [NotificationController::class, 'markRead'])->name('notifications.mark-read');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::post('/clear-read', [NotificationController::class, 'clearRead'])->name('notifications.clear-read');
    Route::get('/{notification}/details', [NotificationController::class, 'details'])->name('notifications.details');
    Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

// Auth Routes
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
