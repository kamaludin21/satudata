<?php

use Illuminate\Support\Facades\Route;

Route::get('/dataset', [App\Http\Controllers\Api\DatasetController::class, 'index'])->name('api.datasets.index');
Route::get('/dataset/{orgs}/{slug}', [App\Http\Controllers\Api\DatasetController::class, 'show'])->name('api.datasets.show');
Route::get('/dataset/{orgs}/{slug}/sources/{filename}', [App\Http\Controllers\Api\DatasetController::class, 'showJsonSource'])->name('api.datasets.showJsonSource');

Route::get('/organisasi', [App\Http\Controllers\Api\OrganizationController::class, 'index'])->name('api.organisasi.index');
Route::get('/organisasi/{slug}', [App\Http\Controllers\Api\OrganizationController::class, 'show'])->name('api.organisasi.show');
