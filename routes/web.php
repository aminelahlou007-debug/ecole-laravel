<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/presentation', [PageController::class, 'presentation'])->name('presentation');
Route::get('/resultats', [PageController::class, 'resultats'])->name('resultats');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
