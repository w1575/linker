<?php

declare(strict_types=1);

use App\Events\LinkClicked;
use App\Http\Controllers\WebAuthController;
use App\Models\Link;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main.index');
})->name('home');

Route::middleware('guest:web')->group(function (): void {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->middleware('throttle:30,1')->name('login.store');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [WebAuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

require __DIR__ . '/web/admin.php';

Route::middleware('auth:web')->group(function (): void {
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

    require __DIR__.'/web/link.php';
});


Route::get('/go/{short}', function (string $short) {
    $link = Link::where('short', $short)->firstOrFail();
    if ($link !== null) {
        LinkClicked::dispatch($link);
        return redirect($link->origin);
    }

    return abort(404);
})->name('go-to-origin');
