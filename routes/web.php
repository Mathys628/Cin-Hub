<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;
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

Route::get('/films', [FilmController::class, 'index'])->name('films.index');

Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
Route::post('/films', [FilmController::class, 'store'])->name('films.store');

Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');

Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');

Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');

Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.store');

// Routes accessibles uniquement aux utilisateurs authentifiés (rôle 'user', 'gestionnaire' ou 'admin')
Route::middleware(['auth', 'role:user,gestionnaire,admin'])->group(function () {
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
// Routes accessibles aux utilisateurs authentifiés (user, gestionnaire, admin)
Route::middleware(['auth'])->group(function () {

    // Détails d’un film
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');

    // Profil utilisateur
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');

    // routes pour commenter un film
});
// Routes accessibles uniquement aux gestionnaires (rôle 'gestionnaire' ou 'admin')
Route::middleware(['auth', 'role:gestionnaire,admin'])->group(function () {
    Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/films', [FilmController::class, 'store'])->name('films.store');
    Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');


    // routes pour gerer les commentaires
});


Route::middleware(['auth', 'is_admin'])->group(function () {

    Route::resource('users', UserController::class)->except(['show']);

});

// Routes réservées aux gestionnaires et administrateurs pour gérer les films
Route::middleware(['auth', 'role:gestionnaire,admin'])->group(function () {
    Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/films', [FilmController::class, 'store'])->name('films.store');

    Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');
});


// Routes accessibles uniquement aux administrateurs (rôle 'admin')
Route::middleware(['auth', 'role:admin'])->group(function () {
    // routes pour gerer les utlisateurs
});

