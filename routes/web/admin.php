<?php

declare(strict_types=1);

use App\Http\Middleware\Admin;

Route::prefix('admin')
    ->middleware([Admin::class])
    ->group(function () {
        Route::get("/", function (){
            return view('admin.dashboard');
        })->name('admin.dashboard');
    })
;
