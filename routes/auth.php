<?php

use App\Http\Controllers\Auth\Password\ResetController;
use App\Http\Controllers\Auth\Password\SendResetLinkController;
use App\Http\Controllers\Auth\Password\UpdateController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\Auth\Verification\SendVerifyLinkController;
use App\Http\Controllers\Auth\Verification\VerifyController;
use App\Http\Controllers\Profile\UpdatePasswordController;
use App\Http\Controllers\Profile\UpdateProfileController;
use App\Http\Controllers\Profile\ViewController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'pages.auth.login')->name('auth.login.view');
    Route::post('/login', [SessionController::class, 'login'])->name('auth.login.attempt');
    Route::get('/register', [RegistrationController::class, 'create'])->name('auth.register.view');
    Route::post('/register', [RegistrationController::class, 'store'])->name('auth.register.store');

    Route::view('forgot_password', 'pages.auth.password.forgot')->name('auth.password.forgot');
    Route::post('/send_reset_mail', SendResetLinkController::class)->name('auth.password.send_reset_mail');
    Route::view('/new_password/{token}', ResetController::class)->name('auth.password.new.view');
    Route::post('/update_password', UpdateController::class)->name('auth.password.new.set');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'logout'])->name('auth.logout');
    Route::view('/email/verify', 'pages.auth.verify-email')->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', VerifyController::class)->middleware('signed')->name('verification.verify');
    Route::post('/email/send-link', SendVerifyLinkController::class)->middleware('throttle:6,1')->name('verification.send');
});

Route::prefix('/profile')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/', ViewController::class)->name('profile.view');
    Route::put('/update', UpdateProfileController::class)->name('profile.update');
    Route::put('/update-password', UpdatePasswordController::class)->name('profile.password.update');
});
