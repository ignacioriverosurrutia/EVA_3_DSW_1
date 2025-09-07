<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard'); // página simple para mostrar UF +

// Web routes for simple UI pages
Route::view('/login', 'login')->name('login');
Route::view('/proyectos', 'proyectos');

