<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\MainController;
use App\Http\Middleware\Admin;

Route::prefix('admin')
    ->middleware([Admin::class])
    ->group(function () {
        Route::get("/", [MainController::class, 'index'])
            ->name('admin.dashboard');
        Route::get("/users/");
    })
;
