<?php

declare(strict_types=1);

use App\Http\Controllers\WebLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [WebLinkController::class, 'index'])->name('dashboard');

Route::prefix('dashboard')->name('web.')->group(function (): void {
    Route::resource('links', WebLinkController::class)->only('store', 'edit', 'update', 'destroy');
});
