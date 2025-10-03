<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SurveyController;

Route::get('/auth/login', [AuthController::class, 'showLoginForm']);
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::middleware('jwt.cookie')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('surveys')->name('surveys.')->group(function () {
        Route::get('index', [SurveyController::class, 'index'])->name('index');
        Route::get('create', [SurveyController::class, 'create'])->name('create');
        Route::get('create/success', [SurveyController::class, 'success'])->name('create.success');
        Route::post('/', [SurveyController::class, 'store'])->name('store');
    });

    Route::prefix('companies')->name('companies.')->group(function () {
        Route::get('index', [CompanyController::class, 'index'])->name('index');
        Route::get('create', [CompanyController::class, 'create'])->name('create');
        Route::post('/', [CompanyController::class, 'store'])->name('store');
    });
});
