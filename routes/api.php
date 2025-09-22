<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


//rutas
Route::apiResource('status',StatusController::class);
Route::apiResource('roles',RoleController::class);
Route::apiResource('plans',PlanController::class);
Route::apiResource('categories',CategoryController::class);
Route::apiResource('businesses',BusinessController::class);
Route::apiResource('users',UserController::class);
Route::apiResource('services',ServiceController::class);
Route::apiResource('agendas',AgendaController::class);
Route::apiResource('appointments',AppointmentController::class);
Route::apiResource('customizations',CustomizationsController::class);