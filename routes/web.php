<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('welcome');


// Route::get('/organisasi', function () {
//     return view('organisasi');
// });
Route::get('/organisasi', [App\Http\Controllers\OrganizationController::class, 'index'])->name('organisasi.index');
Route::get('/organisasi/{slug}', [App\Http\Controllers\OrganizationController::class, 'show'])->name('organisasi.show');

// Route::get('/dataset', function () {
//     return view('datasets');
// });
Route::get('/dataset', [App\Http\Controllers\DatasetController::class, 'index'])->name('datasets.index');
Route::get('/dataset/search', [App\Http\Controllers\DatasetController::class, 'search'])->name('datasets.search');
Route::get('/datasets/filter', [App\Http\Controllers\DatasetController::class, 'filter'])->name('datasets.filter');

// route for detail dataset
Route::get('/dataset/{orgs}/{slug}', [App\Http\Controllers\DatasetController::class, 'show'])->name('datasets.show');