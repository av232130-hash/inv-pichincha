<?php


use App\Http\Controllers\CreditoController;
use Illuminate\Support\Facades\Route;

// Ruta para ver el formulario y el reporte
Route::get('/creditos', [CreditoController::class, 'index']);

// Ruta para recibir los datos del formulario
Route::post('/creditos/procesar', [CreditoController::class, 'procesar']);

Route::get('/', function () {
    return view('welcome');
});
