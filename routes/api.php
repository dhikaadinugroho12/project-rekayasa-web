
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Api\UserController;

// REGISTER
Route::post('/register', [LoginController::class, 'register']);

// LOGIN
Route::post('/login', [LoginController::class, 'loginApi']);

Route::middleware('auth:sanctum')->group(function () {

    // CRUD USER
    Route::apiResource('users', UserController::class);

    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logoutApi']);
});
