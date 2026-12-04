<?php

use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\PassController;
use App\Http\Controllers\Api\PriceCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/categories', [PriceCategoryController::class, 'index']);
Route::get('/destinations', [DestinationController::class, 'index']);
Route::get('/destinations/{destination:slug}', [DestinationController::class, 'show']);
Route::get('/passes', [PassController::class, 'index']);
Route::get('/passes/{pass}', [PassController::class, 'show']);
