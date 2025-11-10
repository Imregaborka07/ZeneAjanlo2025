<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get("/", [AlbumController::class, 'index'])->name('albums.index');
Route::get("albums/{genre}", [AlbumController::class, 'genre'])->name('albums.genre');
Route::get("album/{id}", [AlbumController::class, 'show'])->name('albums.show');
