<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StateController;

// GET /states
Route::get('/', [StateController::class, 'index'])->name('web.states.index');
// GET /states/{id}
Route::get('states/{id}', [StateController::class, 'show'])->name('web.states.show');