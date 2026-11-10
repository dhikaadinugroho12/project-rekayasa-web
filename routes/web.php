<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// HALAMAN LOGIN
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

// PROSES LOGIN
Route::post('/actionlogin', [LoginController::class, 'actionLogin'])
    ->name('action.login');

// PROSES LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('actionLogout');

// HALAMAN HOME
Route::get('/', function () {
    return view('page.home');
})->name('home');

// HALAMAN PROFILE
Route::get('/profile', [MahasiswaController::class, 'index'])
    ->name('profile');

// HALAMAN PROJECT
Route::get('/project', [ProjectController::class, 'index'])
    ->name('project.index');

// DETAIL PROJECT
Route::get('/project/{id}', [ProjectController::class, 'show'])
    ->name('project.show');

// HALAMAN ABOUT
Route::get('/about', function () {
    return view('page.about');
})->name('about');

// HALAMAN ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/', function () {
            return view('admin.home');
        })->name('home');

        Route::get('/projects/export-pdf', [AdminProjectController::class, 'exportPdf'])->name('projects.exportPdf');

        Route::get('projects/{id}/pdf', [AdminProjectController::class, 'exportPdfById'])->name('projects.pdfSingle');
        
        // CRUD PROJECT ADMIN
        Route::resource('projects', AdminProjectController::class);

    });
