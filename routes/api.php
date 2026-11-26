<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Endpoint Katalog Media (CRUD + Play)
Route::apiResource('media', MediaController::class)->parameters([
    'media' => 'media'
]);
Route::post('/media/{media}/play', [MediaController::class, 'play']);

// Endpoint User & Manajemen Favorit
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}/favorites', [UserController::class, 'favorites']);
Route::post('/users/{user}/favorites', [UserController::class, 'addFavorite']);
Route::delete('/users/{user}/favorites/{media}', [UserController::class, 'removeFavorite']);