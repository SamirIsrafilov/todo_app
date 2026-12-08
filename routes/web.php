<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('tasks.index'));

Route::controller(TaskController::class)->group(function () {
    Route::get('/tasks', 'index')->name('tasks.index');
    Route::get('/tasks/create','create')->name('tasks.create');
    Route::post('/tasks', 'store')->name('tasks.store');
    Route::get('/{task}/edit', 'edit')->name('tasks.edit');
    Route::put('/{task}', 'update')->name('tasks.update');
    Route::delete('/{task}', 'destroy')->name('tasks.destroy');
    Route::patch('/{task}/toggle', 'toggle')->name('tasks.toggle');
});
