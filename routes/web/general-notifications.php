<?php

declare(strict_types=1);

use App\Http\Controllers\GeneralNotificationController;
use App\Role;

Route::middleware(['role:' . Role::ADMIN, 'role:' . Role::GENERAL_NOTIFICATIONS_MANAGEMENT])->group(function () {
    Route::match(['get', 'post'], 'general-notifications/overview', [GeneralNotificationController::class, 'overview'])
        ->name('general-notifications.overview');

    Route::resource('general-notifications', GeneralNotificationController::class)
        ->parameter('general-notifications', 'notification')
        ->only(['create', 'store', 'edit' , 'destroy']);

    Route::put('general-notifications/{notification}', [GeneralNotificationController::class, 'update'])
        ->name('general-notifications.update');
    Route::patch('general-notifications/{notification}', [GeneralNotificationController::class, 'patch'])
        ->name('general-notifications.patch');
});

Route::post('/general-notifications/markRead', [
    GeneralNotificationController::class,
    'markRead'
])->name('general-notifications.markRead');
