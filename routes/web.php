<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GradeController;

Route::get('/', [GradeController::class, 'index'])->name('grade.index');
Route::post('/grade/calculate', [GradeController::class, 'calculate'])->name('grade.calculate');
