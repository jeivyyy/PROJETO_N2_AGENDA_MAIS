<?php

use Illuminate\Support\Facades\Route;

// <---INDEX--->
// Route::get('/', function () {
//     return view('welcome');
// })->name('welcome');

Route::get('/', function () {
    return view('home');
})->name('home');