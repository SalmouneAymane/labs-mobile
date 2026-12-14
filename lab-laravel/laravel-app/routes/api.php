<?php

use App\Http\Controllers\Api\GenreController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('genres', GenreController::class);
});
