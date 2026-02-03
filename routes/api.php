<?php

use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/wishlist', [WishlistController::class, 'index']);
Route::post('/wishlist', [WishlistController::class, 'store']);
Route::put('/wishlist/{id}/add-saving', [WishlistController::class, 'addSaving']);
Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy']);
Route::get('/summary', [WishlistController::class, 'summary']);