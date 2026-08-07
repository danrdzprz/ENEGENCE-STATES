<?php

use Illuminate\Support\Facades\Route;

use Src\Contexts\State\Infrastructure\Http\Controllers\StateController;

Route::prefix('states')->group(function () {
    //GET /api/states
    Route::get('/', [StateController::class, 'index']);
    //GET /api/states/sync
    Route::get('/sync', [StateController::class, 'sync'])->name('api.states.sync');
    //GET /api/states/{id}/cities
    Route::get('/{id}/cities', [StateController::class, 'cities']);
    //GET /api/states/{id}
    Route::get('/{id}', [StateController::class, 'show']);
});