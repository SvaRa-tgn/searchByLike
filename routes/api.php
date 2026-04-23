<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::get('/v1/products/search', [ProductController::class, 'searchGet']);
Route::post('/v1/products/search', [ProductController::class, 'searchPost']);
