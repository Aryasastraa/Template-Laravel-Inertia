<?php

declare(strict_types=1);

use App\Modules\Auth\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
