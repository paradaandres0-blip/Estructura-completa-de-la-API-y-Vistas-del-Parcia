<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductoController;

// --- AUTH ---
Route::post('/auth', [AuthController::class, 'login']);

// --- PRODUCTOS ---
Route::apiResource('productos', ProductoController::class);
