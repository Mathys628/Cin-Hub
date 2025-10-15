<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});



Route::get('/contact', function () {
    return view('contact');
});

Route::get('/pres', function () {
    return view('presentation');
});

