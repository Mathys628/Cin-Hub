<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});



Route::view('/contact', 'contact');

Route::view('/presentation', 'presentation');

//Route::get('/pres', function () {
 //   return view('presentation');
//});

