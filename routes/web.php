<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('students/read', [StudentController::class, 'index'])
    ->name('students.read');

Route::get('students/create', [StudentController::class, 'create'])
    ->name('students.create');

Route::post('students/create', [StudentController::class, 'store'])
    ->name('students.store');
