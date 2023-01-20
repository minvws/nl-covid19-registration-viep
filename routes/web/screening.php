<?php

declare(strict_types=1);

use App\Http\Controllers\ScreeningController;

Route::middleware(['role:admin', 'role:screening'])->group(function () {
    Route::match(['get','post'], '/screening/overview', [ScreeningController::class, 'overview'])
        ->name('screening.overview');
    Route::match(['get'], '/screening/{id}', [ScreeningController::class, 'view'])
        ->name('screening.view');
    Route::match(['post'], '/screening/{id}', [ScreeningController::class, 'update'])
        ->name('screening.update');
});
