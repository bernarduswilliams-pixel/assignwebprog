<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Interactive Multimedia Routes
Route::get('/category/interactive-multimedia', function () {
    return view('im');
});

Route::get('/category/interactive-multimedia/design', function () {
    return view('design');
});

Route::get('/category/interactive-multimedia/animation', function () {
    return view('anime');
});

Route::get('/category/interactive-multimedia/interaction', function () {
    return view('inter');
});

// Software Engineering Routes
Route::get('/category/software-engineering', function () {
    return view('se');
});

Route::get('/category/software-engineering/ui-ux', function () {
    return view('ui');
});

Route::get('/category/software-engineering/game', function () {
    return view('game');
});

Route::get('/category/software-engineering/3d', function () {
    return view('tridi');
});

Route::get('/writers', function () {
    return view('writers');
});

Route::get('/popular', function () {
    return view('popular');
});

Route::get('/about', function () {
    return view('about');
});
