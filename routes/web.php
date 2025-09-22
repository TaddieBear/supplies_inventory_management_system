<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\RedirectIfNotAuthenticated;
use App\Http\Middleware\PreventBackHistory;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', fn () => view('auth.register'))->name('register');

/*
|--------------------------------------------------------------------------
| Admin-only
| Middleware: 
|   1. RedirectIfNotAuthenticated: checks 'admin' guard
|   2. PreventBackHistory: prevents back button after logout
|--------------------------------------------------------------------------
*/
Route::middleware([
        'auth:admin', 
        RedirectIfNotAuthenticated::class . ':admin,admin', 
        PreventBackHistory::class
    ])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        Route::view('/supplies',  'admin.supplies')->name('supplies');
        Route::view('/staff',     'admin.staff')->name('staff');
        Route::view('/requests',  'admin.requests')->name('requests');
    });

/*
|--------------------------------------------------------------------------
| Shared pages for any approved user (admin or teacher)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'check.approved'])->group(function () {
    Route::view('/requests/logs', 'request-logs')->name('requests.logs');
    Route::view('/reports',       'reports')->name('reports.index');
    Route::view('/settings',      'settings')->name('settings.index');
});
