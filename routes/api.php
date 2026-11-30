<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Api\UserController;

Route::post('/login', [LoginController::class, 'LoginApi']);
Route::post('/register', [LoginController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::get('/users-list', [UserController::class, 'getData'])->name('list-users');
    Route::post('/logout', [LoginController::class, 'logoutApi']);
});