<?php

namespace App\Http\Controllers;
use App\Models\Agendamento;
use App\Models\Cliente;
use Illuminate\Http\Request;

class AgendamentoController extends Controller
{
    // Lista todos os agendamentos de hoje em diante
    public function index()
    {
        $agendamentos = Agendamento::with('cliente')
            ->where('data', '>=', today())
            ->orderBy('data')
            ->orderBy('hora')
            ->get();

        return view('agendamentos.index',
            compact('agendamentos'));
    }

    // Exibe formulário de novo agendamento
    public function create()
    {
        $clientes = Cliente::orderBy('nome')->get();
        return view('agendamentos.create',
            compact('clientes'));
    }

    // Salva novo agendamento
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'data'       => 'required|date|after_or_equal:today',
            'hora'       => 'required',
            'tipo_treino'=> 'required|string|max:100',
        ]);

        Agendamento::create($request->all());

        return redirect()->route('agendamentos.index')
            ->with('sucesso',
                'Agendamento criado com sucesso!');
    }

    // Exibe formulário de edição
    public function edit(Agendamento $agendamento)
    {
        $clientes = Cliente::orderBy('nome')->get();
        return view('agendamentos.edit',
            compact('agendamento', 'clientes'));
    }

    // Atualiza agendamento
    public function update(Request $request,
                           Agendamento $agendamento)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'data'       => 'required|date',
            'hora'       => 'required',
            'status'     => 'required|in:confirmado,cancelado,concluido',
        ]);

        $agendamento->update($request->all());

        return redirect()->route('agendamentos.index')
            ->with('sucesso', 'Atualizado com sucesso!');
    }

    // Remove agendamento
    public function destroy(Agendamento $agendamento)
    {
        $agendamento->delete();
        return redirect()->route('agendamentos.index')
            ->with('sucesso', 'Agendamento removido.');
    }
}
