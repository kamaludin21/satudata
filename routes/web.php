<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('welcome');
Route::get('/organisasi', [App\Http\Controllers\OrganizationController::class, 'index'])->name('organisasi.index');
Route::get('/organisasi/{slug}', [App\Http\Controllers\OrganizationController::class, 'show'])->name('organisasi.show');
Route::get('/dataset', [App\Http\Controllers\DatasetController::class, 'index'])->name('datasets.index');
Route::get('/dataset/search', [App\Http\Controllers\DatasetController::class, 'search'])->name('datasets.search');
Route::get('/datasets/filter', [App\Http\Controllers\DatasetController::class, 'filter'])->name('datasets.filter');
Route::get('/dataset/{orgs}/{slug}', [App\Http\Controllers\DatasetController::class, 'show'])->name('datasets.show');

Route::get('dokumentasi-api', function () {
    return view('dokumentasi-api');
})->name('dokumentasiapi');