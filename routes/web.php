<?php
use App\Http\Controllers\AgendamentoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

// Rota principal redireciona para agendamentos
Route::get('/', function () {
    return redirect()->route('agendamentos.index');
});


Route::resource('agendamentos', AgendamentoController::class);

Route::resource('clientes', ClienteController::class);