<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StreetFoodController;

Route::get('/', [StreetFoodController::class, 'index']);
Route::get('/streetfood/{id}', [StreetFoodController::class, 'show']);
Route::get('/streetfood/{id}/menu', [StreetFoodController::class, 'menu']);