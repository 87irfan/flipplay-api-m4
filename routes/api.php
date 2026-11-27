<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('media', MediaController::class)->parameters([
    'media' => 'media'
]);

Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}/watchlist', [UserController::class, 'watchlist']);
Route::post('/users/{user}/watchlist', [UserController::class, 'addWatchlist']);
Route::delete('/users/{user}/watchlist/{media}', [UserController::class, 'removeWatchlist']);