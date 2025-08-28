<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JogoController;

Route::get('/jogos', [JogoController::class, 'index']);
Route::post('/jogos', [JogoController::class, 'store']);



?>