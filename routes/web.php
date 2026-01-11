<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StreetFoodController;
use App\Http\Controllers\MenuController;

Route::get('/', [StreetFoodController::class, 'index']);
Route::get('/streetfood/{id}', [StreetFoodController::class, 'show']);
Route::get('/streetfood/{id}/menu', [StreetFoodController::class, 'menu']);

Route::get('/dashboard', [StreetfoodController::class, 'dashboard']);
Route::get('/dashboard/create', [StreetfoodController::class, 'create']);
Route::post('/streetfood/store', [StreetfoodController::class, 'store']);
Route::get('/streetfood/edit/{id}', [StreetfoodController::class, 'edit']);
Route::post('/streetfood/update/{id}', [StreetfoodController::class, 'update']);
Route::post('/streetfood/delete/{id}', [StreetfoodController::class, 'destroy']);

Route::get('/menu/create/{streetfood_id}', [MenuController::class, 'create']);
Route::post('/menu/store', [MenuController::class, 'store']);

Route::get('/lokasi/{location}', [StreetFoodController::class, 'byLocation']);