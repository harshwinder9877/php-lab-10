<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Page1Controller;

Route::get('/', [AuthController::class, 'home']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/page1', [Page1Controller::class, 'page1']);
Route::post('/logout', [AuthController::class, 'logout']);
