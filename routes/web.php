<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => false,
    ]);
})->name('home');

Route::resource('projects', App\Http\Controllers\ProjectController::class)
    ->middleware(['auth', 'verified']);

Route::resource('tasks', App\Http\Controllers\TaskController::class)
    ->middleware(['auth', 'verified']);

Route::post('tasks/reorder', [App\Http\Controllers\TaskController::class, 'reorder'])
    ->name('tasks.reorder')
    ->middleware(['auth', 'verified']);

require __DIR__.'/settings.php';
