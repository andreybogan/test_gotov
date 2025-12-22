<?php

use App\Http\Controllers\API\ProjectController;
use Illuminate\Support\Facades\Route;

// Роутеры по работе с API проектов.
Route::group(['prefix' => 'projects'], function () {
    Route::get('/', [ProjectController::class, 'index']);
    Route::get('/{project:slug}', [ProjectController::class, 'show']);
});
