<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeriesController;

Route::get('/', [SeriesController::class, 'home'])->name('home');
Route::get('/series', [SeriesController::class, 'index'])->name('series.index');
Route::get('/series/create', [SeriesController::class, 'create'])->name('series.create');
Route::get('/series/{id}', [SeriesController::class, 'show'])->whereNumber('id')->name('series.show');
Route::post('/series', [SeriesController::class, 'store'])->name('series.store');
Route::delete('/series/{id}', [SeriesController::class, 'destroy'])->whereNumber('id')->name('series.destroy');
