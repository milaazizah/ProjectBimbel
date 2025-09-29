<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function (){
    return view('indexhome');
});
Route::get('/daftar', function (){
    return view('daftar');
});
