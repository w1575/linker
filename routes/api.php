<?php

declare(strict_types=1);

use App\Http\Controllers\Api\MainController;
use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']);

Route::apiResource('links', LinkController::class)->middleware('auth:sanctum');
