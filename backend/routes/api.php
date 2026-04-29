<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\DoctorController;  
use App\Http\Controllers\AuthController;
Route::apiResource('patients', PatientController::class);
Route::apiResource('doctors', DoctorController::class); 
Route::apiResource('appointments', AppointmentController::class);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'user']); 
