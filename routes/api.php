
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;

// Listar todos los eventos.
Route::get('/events', [EventController::class, 'index']);

// Mostrar un evento específico.
Route::get('/events/{event}', [EventController::class, 'show']);

// Registrar un evento.
Route::post('/events', [EventController::class, 'store']);
