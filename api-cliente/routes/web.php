<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\studentController; 


Route::get('/', [studentController::class, 'index'])->name('student.index'); 
Route::get('/student', [studentController::class,'create'])->name('student.create');
Route::get('/student/delete/{id}', [studentController::class, 'destroy'])->name('student.delete'); 
Route::post('/student', [studentController::class,'store'])->name('student.store');
Route::get('/student/{id}', [studentController::class,'view'])->name('student.view');
Route::post('/student/update', [studentController::class,'update'])->name('student.update');