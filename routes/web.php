<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/optimalisasiperan', function () {
    return view('optimalisasiperan');
});

Route::get('/risiko', function () {
    return view('risiko');
});

Route::get('/screentime', function () {
    return view('screentime');
});

Route::get('/cegahkecelakaan', function () {
    return view('cegahkecelakaan');
});