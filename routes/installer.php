<?php

use App\Http\Controllers\Installer\AdminController;
use App\Http\Controllers\Installer\DatabaseController;
use App\Http\Controllers\Installer\DemoController;
use App\Http\Controllers\Installer\RequirementsController;
use App\Http\Controllers\Installer\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::prefix('install')
    ->middleware(['installer.errors', 'restrict.during.install', 'no.cache'])
    ->group(function () {
        Route::get('/', [WelcomeController::class, 'show'])->name('install.welcome');
        Route::post('/language', [WelcomeController::class, 'setLanguage'])->name('install.language');
        Route::get('/requirements', [RequirementsController::class, 'show'])
            ->name('install.requirements');

        Route::get('/database', [DatabaseController::class, 'show'])->name('install.database');
        Route::post('/database', [DatabaseController::class, 'save'])->name('install.database.save');
        Route::get('/database/migrate', [DatabaseController::class, 'migrate'])->name('install.database.migrate');
        Route::post('/database/migrate/step', [DatabaseController::class, 'runStep'])->name('install.database.migrate.step');

        // Milestone guards (SEC #22). These pages cannot be authenticated —
        // there is no user until the admin step — so the ordering IS the
        // control. Without it anyone reaching a half-installed site could POST
        // /install/complete, which writes the install lock and permanently
        // 404s the wizard: an install with no admin account and no way to make
        // one, unrecoverable from the UI.
        Route::get('/admin', [AdminController::class, 'show'])
            ->middleware('installer.step:db_configured,migrations_run')
            ->name('install.admin');
        Route::post('/admin', [AdminController::class, 'save'])
            ->middleware('installer.step:db_configured,migrations_run')
            ->name('install.admin.save');

        Route::get('/demo', [DemoController::class, 'show'])
            ->middleware('installer.step:db_configured,migrations_run,admin_created')
            ->name('install.demo');
        Route::post('/complete', [DemoController::class, 'complete'])
            ->middleware('installer.step:db_configured,migrations_run,admin_created')
            ->name('install.complete');
    });
