<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/organisasi', function () {
    return view('organisasi');
});

Route::get('/organisasi/detail', function () {
    return view('organisasi-detail');
});

Route::get('/dataset', function () {
    return view('datasets');
});
Route::get('/dataset/detail', function () {
    return view('dataset-detail');
});
