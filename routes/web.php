<?php

use App\Http\Controllers\ActeurController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::view('/', 'home')->name('home');
Route::view('/contact', 'contact')->name('contact');
Route::view('/presentation', 'presentation')->name('presentation');

// Films publics
Route::get('/films', [FilmController::class, 'index'])->name('films.index');

// Mot de passe (invités)
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Routes utilisateur authentifié
Route::middleware('auth')->group(function () {

    // Profil
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');


    // Gestionnaires + admin
    Route::middleware(['auth', 'role:gestionnaire,admin'])->group(function () {
        Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
        Route::post('/films', [FilmController::class, 'store'])->name('films.store');
        Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
        Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
        Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');
    });
    // Voir un film (protégé)
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
});



// Admin seulement
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
});

use App\Http\Controllers\MediaController;

Route::middleware(['auth'])->prefix('medias')->group(function () {
    Route::post('/upload', [MediaController::class, 'upload'])->name('medias.upload');
    Route::delete('/{id}', [MediaController::class, 'delete'])->name('medias.delete');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/acteurs/{acteur}', [ActeurController::class, 'show'])->name('acteurs.show');
});


Route::post('/films/{film}/acteurs', [FilmController::class, 'attachActeur'])
    ->name('films.acteurs.attach');

Route::middleware('auth')->group(function () {
    Route::post('/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
    Route::delete('/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])->name('commentaires.delete');
    Route::post('/commentaires/{commentaire}/valider', [CommentaireController::class, 'validateCommentaire'])
        ->middleware('role:admin')
        ->name('commentaires.validate');
});
Route::middleware('auth')->group(function () {
    Route::patch('/commentaires/{commentaire}', [CommentaireController::class, 'update'])
        ->name('commentaires.update');
});
