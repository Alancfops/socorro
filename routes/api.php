<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JogoController;

Route::apiResource('jogos', JogoController::class);


