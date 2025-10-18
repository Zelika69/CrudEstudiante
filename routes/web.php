<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('cursos', App\Http\Controllers\CursoController::class);
Route::resource('estudiantes', App\Http\Controllers\EstudianteController::class);
Route::resource('curso-estudiantes', App\Http\Controllers\CursoEstudianteController::class);
Route::resource('curso-estudiante', App\Http\Controllers\CursoEstudianteController::class);



