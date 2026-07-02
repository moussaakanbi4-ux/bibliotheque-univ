<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LivreApiController; // Le contrôleur API

// Pas de ['index'], juste la classe car il est invokable !
Route::get('/livres', LivreApiController::class)->name('api.livres.index');