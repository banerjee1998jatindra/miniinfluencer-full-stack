<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/watchlist', [ProfileController::class, 'index']);
Route::get('/watchlist/create', [ProfileController::class, 'create']);
Route::post('/watchlist', [ProfileController::class, 'store']);
Route::get('/watchlist/{profile}', [ProfileController::class, 'show']);
Route::post('/watchlist/{profile}/refetch', [ProfileController::class, 'refetch']);


