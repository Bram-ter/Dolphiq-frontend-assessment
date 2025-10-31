<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/form', function () {
    return view('form');
})->name('form');

Route::get('/calendar', function () {
    return view('calendar');
})->name('calendar');
