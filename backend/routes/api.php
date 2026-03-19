<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\PatientController;

Route::apiResource('patients', PatientController::class);
