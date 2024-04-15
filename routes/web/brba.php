<?php

declare(strict_types=1);

use App\Http\Controllers\BrbaOrganisationController;
use App\Http\Controllers\BrbaPdfController;
use App\Http\Controllers\BrbaAccountJobController;
use App\Http\Controllers\BrbaUserController;
use App\Http\Controllers\VaccineBatchController;
use App\Role;

Route::middleware(['auth:web', 'password', 'active'])->group(function () {
    Route::middleware('role:' . Role::BRBA_USER_MANAGEMENT)->group(function () {
        Route::match(['get', 'post'], '/users/brba', [BrbaUserController::class, 'overview'])
            ->name('users.brba.overview');

        Route::get('/users/brba/entry/{id}', [BrbaUserController::class, 'view'])->name('users.brba.view');
    });

    Route::middleware(['needs_writeaccess'])->group(function () {
        Route::middleware('role:' . Role::BRBA_USER_MANAGEMENT)->group(function () {
            Route::get('/users/brba/create', [BrbaUserController::class, 'create'])
                ->name('users.brba.create');
            Route::post('/users/brba/create', [BrbaUserController::class, 'store'])
                ->name('users.brba.store');
            Route::get('/users/brba/entry/{id}/edit', [BrbaUserController::class, 'edit'])
                ->name('users.brba.edit');

            Route::post('/users/brba/entry/{id}/account', [BrbaUserController::class, 'account'])
                ->name('users.brba.account');

            Route::post('/users/brba/entry/{id}/address', [BrbaUserController::class, 'address'])
                ->name('users.brba.address');
            Route::post('/users/brba/entry/{id}/roles', [BrbaUserController::class, 'roles'])
                ->name('users.brba.roles');
            Route::post('/users/brba/entry/{id}/reset', [BrbaUserController::class, 'reset'])
                ->name('users.brba.reset_credentials');

            Route::post('/users/brba/entry/{id}/deactivate', [BrbaUserController::class, 'deactivate'])
                ->name('users.brba.deactivate');
            Route::post('/users/brba/entry/{id}/activate', [BrbaUserController::class, 'activate'])
                ->name('users.brba.activate');
            Route::get('/users/brba/importCsv', [BrbaUserController::class, 'importCsv'])
                ->name('users.brba.import_csv');
            Route::post('/users/brba/storeCsv', [BrbaUserController::class, 'storeCsv'])
                ->name('users.brba.store_csv');

            Route::get('/users/brba/pdf', [BrbaPdfController::class, 'overview'])->name('pdf.brba.overview');
            Route::post('/users/brba/pdf/batch', [BrbaPdfController::class, 'batchDownload'])
                    ->name('pdf.brba.batch_download');
            Route::get('/users/brba/pdf/u/{uuid}/download', [BrbaPdfController::class, 'download'])
                ->name('pdf.brba.download');
            Route::get('/users/brba/pdf/e/{email}/download', [BrbaPdfController::class, 'downloadEmail'])
                ->name('pdf.brba.download_email');
        });

        Route::middleware('role:' . Role::BRBA_USER_MANAGEMENT)->group(function () {
            Route::get('/brba/organisation', [BrbaOrganisationController::class, 'overview'])
                ->name('brba.organisation.overview');
            Route::get('/brba/organisation/create', [BrbaOrganisationController::class, 'new'])
                ->name('brba.organisation.new');
            Route::post('/brba/organisation/create', [BrbaOrganisationController::class, 'create'])
                ->name('brba.organisation.create');

            Route::get('/brba/organisation/{id}', [BrbaOrganisationController::class, 'edit'])
                ->name('brba.organisation.edit');
            Route::post('/brba/organisation/{id}', [BrbaOrganisationController::class, 'update'])
                ->name('brba.organisation.update');
        });

        Route::middleware('config:feature-flag.brba_requests_enabled')->group(function () {
            Route::middleware('role:' . Role::BRBA_PASSWORD_RESET)->group(function () {
                Route::get('/brba/accountjob', [BrbaAccountJobController::class, 'overview'])
                    ->name('brba.accountjob.overview');
                Route::post('/brba/accountjob/{id}/accept', [BrbaAccountJobController::class, 'accept'])
                    ->name('brba.accountjob.accept');
                Route::post('/brba/accountjob/{id}/reject', [BrbaAccountJobController::class, 'reject'])
                    ->name('brba.accountjob.reject');
            });
        });

        Route::middleware('role:' . Role::HPK_CODE_MANAGEMENT)->group(function () {
            Route::match(['get', 'post'], '/vaccineBatches', [VaccineBatchController::class, 'overview'])
                ->name('vaccineBatches.overview');
            Route::match(['post'], '/vaccineBatches/create', [VaccineBatchController::class, 'create'])
                ->name('vaccineBatches.create');
            Route::match(['get', 'post'], '/vaccineBatches/importCsv', [VaccineBatchController::class, 'importCsv'])
                ->name('vaccineBatches.import_csv');
        });
    });
});
