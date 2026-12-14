<?php

use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/genres');
Route::resource('genres', GenreController::class)->except(['create', 'edit', 'show']);
