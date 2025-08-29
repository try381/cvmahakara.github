<?php

use App\Http\Controllers\mahakaraController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
    // return view('about.home',);
// });


Route::get('/home',[mahakaraController::class, 'home'])->name('home');
Route::get('/about',[mahakaraController::class, 'about'])->name('about');
Route::get('/maha',[mahakaraController::class, 'maha'])->name('maha');