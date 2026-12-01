<?php

use App\Http\Controllers\Api\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']);
