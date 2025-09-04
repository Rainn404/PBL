<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
})->name('home');   // kasih nama 'home'

Route::get('/about', function () {
    return view('about');
})->name('about'); 
