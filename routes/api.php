<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('hello', function () {
    return response()->json(['message' => 'Hello API!']);
});

Route::apiResource('products', ProductController::class);