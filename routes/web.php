<?php

declare(strict_types=1);

use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

/* Web Routes */

Route::get('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
Route::get('/two-factor-recovery', function () {
    return view('auth.two-factor-recovery');
})->name('two-factor.recovery');


// Change the language of the page
Route::get('ChangeLanguage/{locale}', function ($locale) {
    if (in_array($locale, Config::get('app.locales'))) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('changelang');

/*/ Authenticated User Routes /*/
Route::middleware(['auth:web', 'active'])->group(function () {
    Route::get('/account', function () {
        return view('profile.show');
    })->name('profile.show');

    Route::get('/account/two-factor', [AccountController::class, 'twoFactor'])
        ->name('profile.two-factor');
    Route::get('/account/generate-recovery-codes', [AccountController::class, 'generateRecoveryCodes'])
        ->name('profile.generate-recovery-codes');

    Route::post('/account/update-password', [AccountController::class, 'changePassword'])
        ->name('profile.update_password');
});

Route::middleware(['auth:web', 'password', 'active'])->group(function () {
    Route::get('/', function () {
        return view('home');
    })->name('home');

    include "web/general-notifications.php";
});
