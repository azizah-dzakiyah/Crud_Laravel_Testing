<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/todos', [todoController::class, 'index'])->name('todos.index');
Route::post('/todos', [todoController::class, 'store'])->name('todos.store');
Route::get('/todos/{todo}/edit', [todoController::class, 'edit'])->name('todos.edit');
Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
Route::delete('/todos/{todo}', [todoController::class, 'destroy'])->name('todos.destroy');
