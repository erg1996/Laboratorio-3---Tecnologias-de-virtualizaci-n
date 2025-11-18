<?php

use App\Http\Controllers\PersonaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('personas.index');
});

Route::resource('personas', PersonaController::class);