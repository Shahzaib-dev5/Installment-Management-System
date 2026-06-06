<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecoveryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy'])->middleware('permission:products.view');
    Route::resource('customers', CustomerController::class)->only(['index', 'show', 'store', 'update', 'destroy'])->middleware('permission:customers.view');
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show'])->middleware('permission:sales.view');
    Route::get('/recoveries', [RecoveryController::class, 'index'])->name('recoveries.index')->middleware('permission:recoveries.view');
    Route::post('/recoveries', [RecoveryController::class, 'store'])->name('recoveries.store')->middleware('permission:recoveries.collect');

    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index')->middleware('role:super-admin,admin');
    Route::post('/staff/salesmen', [StaffController::class, 'storeSalesman'])->name('staff.salesmen.store')->middleware('role:super-admin,admin');
    Route::post('/staff/recovery-officers', [StaffController::class, 'storeOfficer'])->name('staff.officers.store')->middleware('role:super-admin,admin');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:reports.view');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export')->middleware('permission:reports.view');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit')->middleware('role:super-admin,admin');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update')->middleware('role:super-admin,admin');
    Route::get('/backups', [BackupController::class, 'index'])->name('backups.index')->middleware('role:super-admin,admin');
    Route::get('/backups/download', [BackupController::class, 'download'])->name('backups.download')->middleware('role:super-admin,admin');
    Route::post('/backups/restore', [BackupController::class, 'restore'])->name('backups.restore')->middleware('role:super-admin,admin');

    Route::get('/documents/sales/{sale}/invoice', [DocumentController::class, 'invoice'])->name('documents.invoice');
    Route::get('/documents/sales/{sale}/agreement', [DocumentController::class, 'agreement'])->name('documents.agreement');
    Route::get('/documents/recoveries/{recovery}/receipt', [DocumentController::class, 'receipt'])->name('documents.receipt');
});
