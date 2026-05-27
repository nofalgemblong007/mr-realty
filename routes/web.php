<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Marketing\DashboardController as MarketingDashboard;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\NotificationController;

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Kelola Marketing
    Route::get('/marketing', [AdminDashboard::class, 'marketing'])->name('marketing.index');
    Route::get('/marketing/create', [AdminDashboard::class, 'createMarketing'])->name('marketing.create');
    Route::post('/marketing', [AdminDashboard::class, 'storeMarketing'])->name('marketing.store');
    Route::get('/marketing/{marketing}/edit', [AdminDashboard::class, 'editMarketing'])->name('marketing.edit');
    Route::put('/marketing/{marketing}', [AdminDashboard::class, 'updateMarketing'])->name('marketing.update');
    Route::delete('/marketing/{marketing}', [AdminDashboard::class, 'destroyMarketing'])->name('marketing.destroy');
    
    // CRUD Tenant
    Route::resource('tenants', TenantController::class);
    
    // CRUD Property
    Route::resource('properties', PropertyController::class);
    Route::delete('properties/images/{image}', [PropertyController::class, 'deleteImage'])->name('properties.images.destroy');
    
    // CRUD Contract
    Route::resource('contracts', ContractController::class);
    Route::post('contracts/{contract}/update-status', [ContractController::class, 'updateStatus'])->name('contracts.update-status');

    // Reports
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportExcel'])->name('reports.excel');
    Route::get('/reports/csv', [\App\Http\Controllers\Admin\ReportController::class, 'exportCsv'])->name('reports.csv');
    Route::get('/reports/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportPdf'])->name('reports.pdf');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    
    // Notification
    Route::post('/notifications/send', [NotificationController::class, 'sendReminder'])->name('notifications.send');
    Route::post('/notifications/bulk', [NotificationController::class, 'sendBulkReminder'])->name('notifications.bulk');
});

// Marketing Routes
Route::middleware(['auth', 'role:marketing'])->prefix('marketing')->name('marketing.')->group(function () {
    Route::get('/dashboard', [MarketingDashboard::class, 'index'])->name('dashboard');
    Route::get('/tenants', [MarketingDashboard::class, 'myTenants'])->name('tenants.index');

    // Marketing Properties
    Route::get('/properties', [\App\Http\Controllers\Marketing\PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/{property}', [\App\Http\Controllers\Marketing\PropertyController::class, 'show'])->name('properties.show');
    });