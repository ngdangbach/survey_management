<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
// Route::post('/logout', [AuthController::class, 'logout'])->middleware('jwt.cookie');
// Route::get('/surveys', function () {
//     return view('home');
// })->middleware('jwt.cookie');
Route::middleware('jwt.cookie')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/surveys', function() {
        return view('survey');
    })->name('surveys');
});
