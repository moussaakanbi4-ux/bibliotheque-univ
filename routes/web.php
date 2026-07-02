<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivreController; // Le contrôleur WEB

Route::get('/', function () {
    return view('welcome');
});

Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');