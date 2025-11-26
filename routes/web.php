<?php

use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('etudiants.index');
});

Route::resource('filieres', FiliereController::class)->except(['show','edit','update']);
Route::resource('etudiants', EtudiantController::class)->except(['show','edit','update']);