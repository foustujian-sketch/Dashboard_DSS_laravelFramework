<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController; // Ini wajib ditambahkan agar CRUD jalan!

// ==========================================
// 1. JALUR TAMPILAN WEB (FRONTEND / VIEWS)
// ==========================================

Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/macro', function () {
    return view('macro');
});

Route::get('/stores', function () {
    return view('store');
});

Route::get('/users', function () {
    return view('users');
});

Route::get('/campaign', function () {
    return view('campaign');
});


// ==========================================
// 2. JALUR MESIN DATA (API BACKEND)
// ==========================================

// Autentikasi
Route::post('/api/login', [AuthController::class, 'login']);

// API untuk Data Dashboard & Analitik
Route::prefix('api/analytics')->group(function () {
    Route::get('/global-overview', [AnalyticsController::class, 'getGlobalOverview']);
    Route::get('/sales-by-type', [AnalyticsController::class, 'getSalesByStoreType']);
    Route::get('/holiday-impact', [AnalyticsController::class, 'getHolidayImpact']);
    Route::get('/campaigns', [AnalyticsController::class, 'getCampaignMetrics']);
    Route::get('/store-details', [AnalyticsController::class, 'getStoreDetails']); 
    Route::put('/store-details/{id}', [AnalyticsController::class, 'updateStoreDetails']);
    Route::get('/macro', [AnalyticsController::class, 'getMacroAnalytics']); 
});

// API untuk Operasi CRUD (User Management)
Route::prefix('api/users')->group(function () {
    Route::get('/', [UserController::class, 'index']);          // Read (Menampilkan data)
    Route::post('/', [UserController::class, 'store']);         // Create (Menyimpan data baru)
    Route::put('/{id}', [UserController::class, 'update']);     // Update (Mengedit data)
    Route::delete('/{id}', [UserController::class, 'destroy']); // Delete (Menghapus data)
});

// API Store Manager Overview
Route::get('/api/store/overview', [AnalyticsController::class, 'getStoreOverview']);

// ==========================================
// 3. VIEWS UNTUK STORE MANAGER
// ==========================================
Route::get('/my-store', function () {
    return view('manager.overview'); 
});

Route::get('/my-departments', function () {
    return view('manager.departments'); 
});

Route::get('/my-campaigns', function () {
    return view('manager.campaigns'); 
});

Route::get('/campaigns/overview', [AnalyticsController::class, 'getCampaignOverview']);

Route::get('/store/departments/export', [\App\Http\Controllers\AnalyticsController::class, 'exportDepartments']);

Route::get('/store/departments/export', [AnalyticsController::class, 'exportDepartments']);

Route::prefix('api')->group(function () {
    // Pastikan rute-rute API kamu yang lain juga ada di dalam sini ya!
    Route::get('/store/overview', [AnalyticsController::class, 'getStoreOverview']);
    Route::get('/store/details', [AnalyticsController::class, 'getStoreDetails']);
    Route::get('/campaigns/overview', [AnalyticsController::class, 'getCampaignOverview']);
    
    // Ini rute EXPORT yang baru kita buat
    Route::get('/store/departments/export', [AnalyticsController::class, 'exportDepartments']);
});

Route::get('/my-departments/all', function () {
    return view('manager.departments-all'); 
});