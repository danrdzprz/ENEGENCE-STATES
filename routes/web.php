<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StateController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('states', [StateController::class, 'index'])->name('api.states.index');