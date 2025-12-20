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
use App\Http\Controllers\Teacher\CartController;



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

        // Categories + Supplies Management
        Route::get('/supplies', [SuppliesCategoryController::class, 'index'])->name('supplies.index');

        // Categories
        Route::post('/categories', [SuppliesCategoryController::class, 'storeCategory'])->name('categories.store');
        Route::patch('/categories/{category}', [SuppliesCategoryController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [SuppliesCategoryController::class, 'destroyCategory'])->name('categories.destroy');

        // Supplies
        Route::post('/supplies', [SuppliesCategoryController::class, 'storeSupply'])->name('supplies.store');
        Route::patch('/supplies/{supply}', [SuppliesCategoryController::class, 'updateSupply'])->name('supplies.update');
        Route::delete('/supplies/{supply}', [SuppliesCategoryController::class, 'destroySupply'])->name('supplies.destroy');
        Route::get('/supplies/{id}', [SuppliesCategoryController::class, 'getSupply'])->name('supplies.get');
        Route::patch('/supplies/{id}/add-quantity', [SuppliesCategoryController::class, 'addQuantity'])->name('supplies.addQuantity');
        // Inside the admin middleware group
        Route::post('/supplies/check-duplicate', [SuppliesCategoryController::class, 'checkDuplicate'])
            ->name('supplies.checkDuplicate');

        // Staff
        Route::resource('/staff', StaffController::class)->except(['create', 'edit', 'show']);
        Route::patch('/staff/{id}/approve', [StaffController::class, 'approve'])->name('staff.approve');
        Route::patch('/staff/{id}/reject', [StaffController::class, 'reject'])->name('staff.reject');
        Route::patch('/staff/{id}/disable', [StaffController::class, 'disable'])->name('staff.disable');
        Route::patch('/staff/{id}/enable', [StaffController::class, 'enable'])->name('staff.enable');
        Route::post('/staff/{id}/disable', [StaffController::class, 'disable'])->name('admin.staff.disable');

        // Requests
        Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
        Route::post('/requests/{id}/approve', [RequestController::class, 'approve'])->name('requests.approve');
        Route::post('/requests/{id}/deny', [RequestController::class, 'deny'])->name('requests.deny');

        // QR Release Confirmation (Admin scans QR)
        Route::post('/requests/confirm-release', [RequestController::class, 'confirmRelease'])->name('requests.confirmRelease');

        // ✅ NEW: QR Code Routes
        Route::get('/requests/{id}/qr-code', [RequestController::class, 'getQRCode'])->name('requests.qrCode');
        Route::post('/requests/confirm-release', [RequestController::class, 'confirmRelease'])->name('requests.confirmRelease');
        // Priority queue management
        Route::post('/requests/{id}/add-priority', [RequestController::class, 'addToPriority'])->name('requests.addToPriority');
        Route::post('/requests/{id}/remove-priority', [RequestController::class, 'removeFromPriority'])->name('requests.removeFromPriority');
        Route::post('/requests/process-priority', [RequestController::class, 'processPriorityRequests'])->name('requests.processPriority');
    });

/*
|--------------------------------------------------------------------------
| Teacher-only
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

        // Cart Routes (NEW)
        Route::get('/cart', [CartController::class, 'index'])->name('cart');
        Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
        Route::patch('/cart/{id}/update', [CartController::class, 'updateQuantity'])->name('cart.update');
        Route::delete('/cart/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
        Route::delete('/cart', [CartController::class, 'clearCart'])->name('cart.clear');
        Route::post('/cart/submit', [CartController::class, 'submitCart'])->name('cart.submit');

        // My Requests
        Route::get('/my-requests', [TeacherRequestController::class, 'index'])->name('my-requests');
        Route::post('/my-requests/{id}/cancel', [TeacherRequestController::class, 'cancel'])->name('my-requests.cancel');

<<<<<<< HEAD
        // QR Code Scanner Page
        Route::get('/scan-qr', function () {
            return view('teacher.scan-qr');
        })->name('scan-qr');

        // QR Code Release Confirmation - UPDATED TO POST
        Route::post('/requests/confirm-release', [RequestController::class, 'confirmRelease'])->name('requests.confirmRelease');

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        // Profile routes
        Route::get('/profile', [App\Http\Controllers\Teacher\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [App\Http\Controllers\Teacher\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [App\Http\Controllers\Teacher\ProfileController::class, 'updatePassword'])->name('profile.password');
<<<<<<< HEAD
=======

        Route::get('/notifications/fetch', [TeacherController::class, 'fetchNotifications'])->name('notifications.fetch');
        Route::post('/notifications/{id}/read', [TeacherController::class, 'markNotificationAsRead']);
        Route::post('/notifications/mark-all-read', [TeacherController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    });
