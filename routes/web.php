<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\RedirectIfNotAuthenticated;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SuppliesCategoryController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Teacher\TeacherRequestController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [LoginController::class, 'register'])->name('register');

/*
|--------------------------------------------------------------------------
| Admin-only
| Middleware:
|   1. RedirectIfNotAuthenticated: checks if logged in as admin
|   2. PreventBackHistory: prevents back button after logout
|--------------------------------------------------------------------------
*/


Route::middleware([
    'auth',
    RedirectIfNotAuthenticated::class . ':admin',
    PreventBackHistory::class
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ✅ Categories + Supplies Management
        Route::get('/supplies', [SuppliesCategoryController::class, 'index'])->name('supplies.index');

        // ---- Categories ----
        Route::post('/categories', [SuppliesCategoryController::class, 'storeCategory'])->name('categories.store');
        Route::patch('/categories/{category}', [SuppliesCategoryController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [SuppliesCategoryController::class, 'destroyCategory'])->name('categories.destroy');

        // ---- Supplies ----
        Route::post('/supplies', [SuppliesCategoryController::class, 'storeSupply'])->name('supplies.store');
        Route::patch('/supplies/{supply}', [SuppliesCategoryController::class, 'updateSupply'])->name('supplies.update');
        Route::delete('/supplies/{supply}', [SuppliesCategoryController::class, 'destroySupply'])->name('supplies.destroy');

        // Get supply data by ID (for QR scanner)
        Route::get('/supplies/{id}', [SuppliesCategoryController::class, 'getSupply'])->name('supplies.get');

        // Add quantity after scanning
        Route::patch('/supplies/{id}/add-quantity', [SuppliesCategoryController::class, 'addQuantity'])->name('supplies.addQuantity');


        // ---- Staff ----
        Route::resource('/staff', StaffController::class)->except(['create', 'edit', 'show']);
        Route::patch('/staff/{id}/approve', [StaffController::class, 'approve'])->name('staff.approve');
        Route::patch('/staff/{id}/reject', [StaffController::class, 'reject'])->name('staff.reject');

        // ---- Requests ----
        Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
        Route::post('/requests/{id}/approve', [RequestController::class, 'approve'])->name('requests.approve');
        Route::post('/requests/{id}/deny', [RequestController::class, 'deny'])->name('requests.deny');



        // Priority queue management
        Route::post('/requests/{id}/add-priority', [RequestController::class, 'addToPriority'])->name('requests.addToPriority');
        Route::post('/requests/{id}/remove-priority', [RequestController::class, 'removeFromPriority'])->name('requests.removeFromPriority');
        Route::post('/requests/process-priority', [RequestController::class, 'processPriorityRequests'])->name('requests.processPriority');
    });



/*
|--------------------------------------------------------------------------
| Teacher-only
| Middleware:
|   1. RedirectIfNotAuthenticated: checks if logged in as teacher
|   2. PreventBackHistory: prevents back button after logout
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth',
    RedirectIfNotAuthenticated::class . ':teacher',
    PreventBackHistory::class
])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::post('/change-password', [TeacherDashboardController::class, 'changePassword'])->name('change-password');
        Route::get('/supplies', [App\Http\Controllers\Teacher\SuppliesRequestController::class, 'index'])->name('supplies');
        Route::post('/supplies/request', [App\Http\Controllers\Teacher\SuppliesRequestController::class, 'store'])->name('supplies.request');
        Route::get('/my-requests', [TeacherRequestController::class, 'index'])->name('my-requests');
        Route::post('/my-requests/{id}/cancel', [TeacherRequestController::class, 'cancel'])->name('my-requests.cancel');

        // Profile routes
        Route::get('/profile', [App\Http\Controllers\Teacher\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [App\Http\Controllers\Teacher\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [App\Http\Controllers\Teacher\ProfileController::class, 'updatePassword'])->name('profile.password');

        Route::get('/notifications/fetch', [TeacherController::class, 'fetchNotifications'])->name('notifications.fetch');
        Route::post('/notifications/{id}/read', [TeacherController::class, 'markNotificationAsRead']);
        Route::post('/notifications/mark-all-read', [TeacherController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');
    });
