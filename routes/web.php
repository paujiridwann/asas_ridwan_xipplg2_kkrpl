<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/', function () {
    return view('dataguru');
});

Route::get('/', function () {
    return view('profil');
});