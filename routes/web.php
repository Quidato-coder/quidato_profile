<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); // renders resources/views/home.blade.php
});

Route::get('/about', function () {
    return view('about'); // create about.blade.php similarly if needed
});

Route::get('/gallery', function () {
    return view('gallery'); // create gallery.blade.php if you want
});
