<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.Home');
}) -> name('Home');

Route::get('/load', function () {
    return view('pages.Load');
}) -> name('Load');

Route::get('/record', function () {
    return view('pages.Record');
}) -> name('Record');