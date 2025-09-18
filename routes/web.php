<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

Route::get('/', fn() => view('form'));
Route::get('/form', [CalculatorController::class, 'showForm'])->name('form');
Route::post('/submitPost', [CalculatorController::class, 'submitForm'])->name('submitPost');