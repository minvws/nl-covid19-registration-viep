<?php

declare(strict_types=1);

use App\Http\Controllers\ScreeningController;
use App\Role;

Route::middleware('config:feature-flag.brba_screening_enabled')->group(function () {
    Route::middleware('role:' . Role::SCREENING)->group(function () {
        Route::match(['get','post'], '/screening/overview', [ScreeningController::class, 'overview'])
            ->name('screening.overview');
        Route::match(['get'], '/screening/{id}', [ScreeningController::class, 'view'])
            ->name('screening.view');
        Route::match(['post'], '/screening/{id}', [ScreeningController::class, 'update'])
            ->name('screening.update');
    });
});
