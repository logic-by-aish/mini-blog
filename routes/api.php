<?php

use App\Http\Controllers\Api\BlogApiController;
use Illuminate\Support\Facades\Route;

Route::get('/blogs', [BlogApiController::class, 'index']);
