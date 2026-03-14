<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Sf10Controller;

// Home -> student list
Route::get('/', [StudentController::class, 'index'])->name('home');

// Student CRUD
Route::resource('/students', StudentController::class);

/*
|--------------------------------------------------------------------------
| SF10 Routes (CLEAN VERSION)
|--------------------------------------------------------------------------
*/

// Show upload form
Route::get('/students/{student}/sf10/upload', [Sf10Controller::class, 'create'])
    ->name('sf10.upload');

// Store uploaded file
Route::post('/students/{student}/sf10/upload', [Sf10Controller::class, 'store'])
    ->name('sf10.store');

// Show all SF10 files of a student
Route::get('/students/{student}/sf10', [Sf10Controller::class, 'index'])
    ->name('sf10.index');

// View & Download
Route::get('/sf10-view/{id}', [Sf10Controller::class, 'view'])
    ->name('sf10.view');

Route::get('/sf10-download/{id}', [Sf10Controller::class, 'download'])
    ->name('sf10.download');
