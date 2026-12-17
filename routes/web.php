<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('index'))->name('home');
Route::get('/privacy', fn() => view('privacy'));
Route::get('/terms', fn() => view('terms'));
Route::get('/media', fn() => view('media'));