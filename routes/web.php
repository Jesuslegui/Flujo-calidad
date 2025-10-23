<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalidadController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [CalidadController::class, 'index'])->name('inicio');
Route::get('/gitflow', [CalidadController::class, 'gitflow'])->name('gitflow');
Route::get('/automatizacion', [CalidadController::class, 'automatizacion'])->name('automatizacion');
Route::get('/ejemplo', [CalidadController::class, 'ejemplo'])->name('ejemplo');
Route::get('/roles', [CalidadController::class, 'roles'])->name('roles');
Route::get('/validaciones', [CalidadController::class, 'validaciones'])->name('validaciones');
