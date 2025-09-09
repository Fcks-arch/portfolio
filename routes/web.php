<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/person1', function () {
    return view('person1');
});

Route::get('/person2', function () {
    return view('person2');
});

Route::get('/person3', function () {
    return view('person3');
});
