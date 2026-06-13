<?php
use App\Http\Controllers\AgendamentoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

// Rota principal redireciona para agendamentos
Route::get('/', function () {
    return redirect()->route('agendamentos.index');
});

// Todas as rotas CRUD de agendamentos
// Isso cria automaticamente:
// GET    /agendamentos         → index()
// GET    /agendamentos/create  → create()
// POST   /agendamentos         → store()
// GET    /agendamentos/{id}/edit → edit()
// PUT    /agendamentos/{id}    → update()
// DELETE /agendamentos/{id}    → destroy()
Route::resource('agendamentos', AgendamentoController::class);

Route::resource('clientes', ClienteController::class);