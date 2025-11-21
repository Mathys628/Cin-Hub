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


// 🔥 Route index personnalisée (tu l'avais déjà)
Route::get('/films', [FilmController::class, 'index'])->name('films.index');


// 🔥 CRUD complet pour les films
Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
Route::post('/films', [FilmController::class, 'store'])->name('films.store');

Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');

Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');

Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');
