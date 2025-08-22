<?php

use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Route;


Route::resource('/tareas', TareaController::class);

Route::patch('/tareas/{tarea}/completar', [TareaController::class, 'completar'])->name('tareas.completar');