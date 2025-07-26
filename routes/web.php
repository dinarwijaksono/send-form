<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/form/question/{code}', [FormController::class, 'question']);
Route::get('/form/answer/{code}', [FormController::class, 'answer']);
Route::get('/form/{code}', [FormController::class, 'index']);
