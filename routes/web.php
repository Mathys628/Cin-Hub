<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/presentation', function () {
    return view('presentation');
})->name('presentation');



Route::get('/films', [FilmController::class,'index'])->name('films.index');
Route::get('/films/{film}', [App\Http\Controllers\FilmController::class, 'show'])->name('films.show');

