<?php

use App\Http\Controllers\authMobileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HisController;
use App\Http\Controllers\ApproveController;
use App\Http\Controllers\CpptApiController;
use App\Http\Controllers\cutiController;
use App\Http\Controllers\newemployeesController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\SakitController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

// Public: login + health check
Route::post('auth/mobile', [authMobileController::class, "store"])->withoutMiddleware([VerifyCsrfToken::class]);
Route::post('/check-connection', function () {
    return true;
});

// Semua endpoint lain wajib token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Membuat karyawan (sekaligus akun login) hanya untuk admin/SDM
    Route::post('create/employees', [newemployeesController::class, 'create'])
        ->middleware('role:admin,sdm')
        ->withoutMiddleware([VerifyCsrfToken::class]);

    Route::get('newemployees', [newemployeesController::class, 'index'])->name('newemployees.index');

    //api user
    Route::get('get/today_schd', [DashboardController::class, 'TodaySchd']);
    Route::get('get/schd', [HisController::class, 'myJadwal']);
    Route::get('get/user/{emp}', [HisController::class, 'user']);
    Route::post('auth/mobile/ubah_password', [authMobileController::class, "UbahPassword"]);
    Route::post('absen/store', [DashboardController::class, 'absenMobile']);
    Route::get('absen/history', [DashboardController::class, 'HistoryAbsen']);
    Route::post('data/dokter/pasient/{flag}', [HisController::class, 'get_patient']);
    Route::post('data/dokter/get_counter', [HisController::class, 'get_counter']);
    Route::get('get/nurse/patient/{flag}/{uuid}', [HisController::class, 'get_patient_list']);

    Route::post("/data/dashboard/profile", [HisController::class, 'profile']);
    Route::post('/data/dashboard_patient/tab/{section}/{nameid}', [HisController::class, 'get_data_patient']);
    Route::get('get/permohonan', [ApproveController::class, 'getDataPermohonanForMobileApproval']);
    Route::get('get/approval', [ApproveController::class, 'getDataForMobileApproval']);
    Route::get('get/approval/data/{type}/{id_permohonan}', [ApproveController::class, 'dataForMobile']);
    Route::post('store/approval/{answer}', [ApproveController::class, 'storeApproveMobile']);

    Route::get('get/form', [cutiController::class, 'getForm']);
    Route::prefix('cuti')->group(function () {
        Route::get('/', [cutiController::class, 'getCutiApi']);
        Route::get('form', [cutiController::class, 'getForm']);
        Route::post('create', [cutiController::class, 'createApi']);
        Route::post('update/{id}', [cutiController::class, 'updateApi']);
        Route::delete('delete/{id}', [cutiController::class, 'deleteApi']);
    });

    Route::prefix('sakit')->group(function () {
        Route::get('/', [SakitController::class, 'getSakitApi']);
        Route::post('create', [SakitController::class, 'createApi']);
        Route::put('update/{id}', [SakitController::class, 'updateApi']);
        Route::delete('delete/{id}', [SakitController::class, 'hapusApi']);
    });

    Route::prefix('payroll')->group(function () {
        Route::get('/list', [PayrollController::class, 'PayrollByUserApi']);
        Route::get('/download/{id?}', [PayrollController::class, 'downloadApi']);
        Route::post('/verify-password/{id}', [PayrollController::class, 'verify_passwordApi']);
    });

    Route::prefix('cppt')->group(function () {
        Route::post('/get/get_detail', [CpptApiController::class, 'get_cppt_detail']);
        Route::post('/get/history', [CpptApiController::class, 'get_cppt_history']);
        Route::post('/store/{mode}', [CpptApiController::class, 'store_cppt']);
        Route::post('/delete', [CpptApiController::class, 'delete_cppt']);
        Route::post('/approve/{action}', [CpptApiController::class, 'approve_cppt']);
    });

    Route::prefix('farmasi')->group(function () {
        Route::post('/deliver_confirm', [HisController::class, 'deliver_confirm']);
    });

    Route::post('/master-t/cek_validation', [CpptApiController::class, 'cekValidation']);
});
