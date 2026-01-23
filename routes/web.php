<?php

use Arpon\Support\Facades\Route;

// Home Route
Route::get('/', function () {
    return view('welcome');
})->name('home');