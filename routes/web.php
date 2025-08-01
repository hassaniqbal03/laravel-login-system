<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserManageController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\FileServeController;

// --------------------  Public --------------------
Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// --------------------  Auth (Login, Register, OTP) --------------------
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register/request-otp', [RegisterController::class, 'requestOTP'])->name('register.request-otp');
Route::get('/verify-otp', [RegisterController::class, 'showOTPForm'])->name('register.verify-form');
Route::post('/verify-otp', [RegisterController::class, 'verifyOTP'])->name('register.verify-otp');
Route::post('/resend-otp', [RegisterController::class, 'resendOTP'])->name('register.resend-otp');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login.user');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// -------------------- Forgot/Reset Password --------------------
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/send-reset-otp', [PasswordResetController::class, 'sendOTP'])->name('password.send.otp');
Route::get('/verify-reset-otp', [PasswordResetController::class, 'showOTPForm'])->name('password.otp.form');
Route::post('/verify-reset-otp', [PasswordResetController::class, 'verifyOTP'])->name('password.otp.verify');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.reset.update');

// --------------------  User Routes (Protected) --------------------
Route::middleware(['auth', 'check.session'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/profile/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/profile/update', [UserController::class, 'update'])->name('user.update');

    Route::get('/password/change', [UserController::class, 'changePasswordForm'])->name('user.password.form');
    Route::post('/password/change', [UserController::class, 'changePassword'])->name('user.password.update');

    Route::post('/account/delete', [UserController::class, 'delete'])->name('user.delete');
    Route::get('/login-history', [UserController::class, 'loginHistory'])->name('user.login.history');
});

// --------------------  Admin Auth --------------------
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', function () {
    return redirect()->route('admin.login.form')->with('success', 'Logged out!')
           ->cookie('admin_token', '', -1);
})->name('admin.logout');

// --------------------  Admin Routes (Protected & Grouped) --------------------
Route::prefix('admin')->middleware(['verify.admin.token', 'check.admin'])->group(function () {

    Route::get('/dashboard', function () {
        $adminId = session('admin_id');
        $admin = $adminId ? \App\Models\User::find($adminId) : null;

        return view('admin.dashboard', [
            'admin' => $admin ?? (object)['email' => 'Unknown']
        ]);
    })->name('admin.dashboard');

    Route::get('/users', [AdminController::class, 'index'])->name('admin.users');

    Route::get('/users/edit/{id}', [UserManageController::class, 'edit'])->name('admin.user.edit');
    Route::post('/users/update/{id}', [UserManageController::class, 'update'])->name('admin.user.update');
    Route::post('/users/delete/{id}', [UserManageController::class, 'delete'])->name('admin.user.delete');

    Route::get('/export-users', [ExportController::class, 'export'])->name('admin.export.users');

    Route::get('/serve-file', [FileServeController::class, 'serve'])->name('admin.serve.file');

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});