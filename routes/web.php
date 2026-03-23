<?php

use App\Http\Controllers\AuthenticationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\ForgotPasswordController;
use PHPUnit\TextUI\XmlConfiguration\Groups;

Auth::routes(['verify' => true]);

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/login', function () {
    return view('pages.login');
})->name('login')->middleware('guest');

Route::post('/login', [AuthenticationController::class, 'loginSubmit'])->name('login.submit')->middleware('guest');

Route::get('/signup', function () {
    return view('pages.signup');
})->name('signup')->middleware('guest');

Route::post('/signup', [UserController::class, 'signupSubmit'])->name('signupSubmit')->middleware('guest');

Route::get('/logout', [AuthenticationController::class, 'logout'])->name('logout');

// Socialite Authentication
Route::get('/auth/google', [AuthenticationController::class, 'googlelogin'])->name('auth.google');
Route::get('/auth/google/callback', [AuthenticationController::class, 'googleAuthentication'])->name('auth.google.callback');

// forgot password
Route::middleware(['guest'])->group(function () {
Route::get('/forgot-password', [ForgotPasswordController::class, 'forgotPasswordform'])->name('forgot-password');
Route::post('/forgot-password', [ForgotPasswordController::class, 'forgotPasswordSubmit'])->name('forgot-password.submit');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'resetPassword'])->name('reset-password');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPasswordSubmit'])->name('reset-password.submit');
});

// Dashboard Routes
Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin')->middleware('auth');

Route::get('/Staff', [StaffDashboardController::class, 'index'])->name('staff.dashboard')->middleware('auth');
Route::get('/Staff/orders', [StaffDashboardController::class, 'orders'])->name('staff.orders')->middleware('auth');
Route::patch('/Staff/orders/{id}', [StaffDashboardController::class, 'updateOrderStatus'])->name('staff.orders.update')->middleware('auth');
Route::get('/Staff/tables', [StaffDashboardController::class, 'tables'])->name('staff.tables')->middleware('auth');
Route::patch('/Staff/tables/{id}', [StaffDashboardController::class, 'updateTableStatus'])->name('staff.tables.update')->middleware('auth');

Route::get('/Staff/orders/{order}/bill', [StaffDashboardController::class, 'bill'])->name('staff.order.bill')->middleware('auth');

Route::get('/user', function () {
    return view('dashboard');
})->name('user')->middleware('verified');

Route::resource('menu',MenuController::class);

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/thankyou/{order}', [OrderController::class, 'thankyou'])->name('thankyou');

// Table QR Scanning Route
Route::get('/table/{table}/menu', [TableController::class, 'scanQR'])->name('table.menu');

// Admin Routes for Tables and Orders
Route::middleware(['auth'])->group(function () {
    Route::resource('admin/users', UserController::class);
    Route::resource('admin/tables', TableController::class);
    Route::get('admin/tables/{table}/qr', [TableController::class, 'generateQR'])->name('tables.qr');
    Route::get('admin/tables/{table}/qr/view', [TableController::class, 'viewQR'])->name('tables.qr.view');
    Route::get('admin/orders', [OrderController::class, 'index'])->name('admin.orders');

});
