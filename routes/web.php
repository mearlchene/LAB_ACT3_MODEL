<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

/* Register */
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

/* Login */
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

/* Dashboard (Protected) */
Route::get('/dashboard', function () {
    return view('auth.dashboard');
})->middleware('auth');

/* Logout */
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');