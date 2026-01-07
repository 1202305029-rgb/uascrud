<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlatKesehatanController;

Route::apiResource('alat-kesehatan', AlatKesehatanController::class);
