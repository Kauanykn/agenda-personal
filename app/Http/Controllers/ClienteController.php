<?php

namespace App\Http\Controllers;

use App\Models\Cliente; 
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderBy('nome')->get();
        return view('clientes.index', compact('clientes'));
    }

    
    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
         $request->validate([
            'nome'     => 'required|string|max:100',
            'telefone' => 'nullable|string|max:20',
        ]);

        Cliente::create($request->all());

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente cadastrado!');
    }

    
     public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente removido.');
    }

}
