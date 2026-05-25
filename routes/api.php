<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::group(['prefix' => 'v1'], function () {
    
    Route::get('posts', [PostController::class, 'index']);

    
    Route::get('posts/{id}', [PostController::class, 'show']);

    Route::post('posts', [PostController::class, 'store'])->middleware('auth:api');
    Route::put('posts/{id}', [PostController::class, 'update'])->middleware('auth:api');
    Route::delete('posts/{id}', [PostController::class, 'destroy'])->middleware('auth:api');
});

