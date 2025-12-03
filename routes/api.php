<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CantanteController;
use App\Http\Controllers\CancionController;
use App\Models\Cantante;
use App\Models\Cancion;





Route::get('/cantantes/{id}', [CantanteController::class, 'readOne']);
Route::get('/cantantes', [CantanteController::class, 'readAll']);
Route::post('/cantantes', [CantanteController::class, 'create']);
Route::put('/cantantes/{id}', [CantanteController::class, 'update']);
Route::delete('/cantantes/{id}', [CantanteController::class, 'softdelete']);


Route::get('/canciones/{id}', [CancionController::class, 'readOne']);
Route::get('/canciones', [CancionController::class, 'readAll']);
Route::post('/canciones', [CancionController::class, 'create']);
Route::put('/canciones/{id}', [CancionController::class, 'update']);
Route::delete('/canciones/{id}', [CancionController::class, 'delete']);
