<?php

declare(strict_types=1);

use App\Http\Controllers\ViepPdfController;
use App\Http\Controllers\ViepUserController;

Route::middleware(['role:admin', 'role:viep_user_management'])->group(function () {
    Route::match(['get', 'post'], '/users/viep', [ViepUserController::class, 'overview'])
        ->name('users.viep.overview');

    Route::get('/users/viep/entry/{id}', [ViepUserController::class, 'view'])->name('users.viep.view');
});

Route::middleware(['needs_writeaccess'])->group(function () {
    Route::middleware(['role:admin', 'role:viep_user_management'])->group(function () {
        Route::get('/users/viep/create', [ViepUserController::class, 'create'])
            ->name('users.viep.create');
        Route::post('/users/viep/create', [ViepUserController::class, 'store'])
            ->name('users.viep.store');
        Route::get('/users/viep/entry/{id}/edit', [ViepUserController::class, 'edit'])
            ->name('users.viep.edit');

        Route::post('/users/viep/entry/{id}/account', [ViepUserController::class, 'account'])
            ->name('users.viep.account');

        Route::post('/users/viep/entry/{id}/address', [ViepUserController::class, 'address'])
            ->name('users.viep.address');
        Route::post('/users/viep/entry/{id}/roles', [ViepUserController::class, 'roles'])
            ->name('users.viep.roles');
        Route::post('/users/viep/entry/{id}/reset', [ViepUserController::class, 'reset'])
            ->name('users.viep.reset_credentials');

        Route::post('/users/viep/entry/{id}/deactivate', [ViepUserController::class, 'deactivate'])
            ->name('users.viep.deactivate');
        Route::post('/users/viep/entry/{id}/activate', [ViepUserController::class, 'activate'])
            ->name('users.viep.activate');

        Route::get('/users/viep/pdf', [ViepPdfController::class, 'overview'])->name('pdf.viep.overview');
        Route::post('/users/viep/pdf/batch', [ViepPdfController::class, 'batchDownload'])
                ->name('pdf.viep.batch_download');
        Route::get('/users/viep/pdf/{uuid}/download', [ViepPdfController::class, 'download'])->name(
            'pdf.viep.download'
        );
    });
});
