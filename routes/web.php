<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('home');
});

Route::get('/revista', function () {
    return view('home'); // crea revista.blade.php
});

Route::get('/jdm', function () {
    return view('jdm'); // crea jdm.blade.php
});

Route::get('/muscle', function () {
    return view('muscle'); // crea muscle.blade.php
});
