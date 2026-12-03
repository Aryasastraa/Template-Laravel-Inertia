<?php

declare(strict_types=1);

use App\Modules\Setting\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('setting', SettingController::class)->middleware('auth')->name('setting.index');
