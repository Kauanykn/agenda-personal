@extends('layouts.app')

@section('content')
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px">
    <h1 style="font-size:20px; font-weight:500">Clientes</h1>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary"> <b>Novo cliente</b> </a>
  </div>

  @if(session('sucesso'))
    <p class="sucesso">{{ session('sucesso') }}</p>
  @endif

  <table>
    <thead>
      <tr>
        <th>Nome</th>
        <th>Telefone</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse($clientes as $cliente)
      <tr>
        <td>{{ $cliente->nome }}</td>
        <td>{{ $cliente->telefone ?? '—' }}</td>
        <td>
    <form method="POST" action="{{ route('clientes.destroy', $cliente) }}">
        @csrf @method('DELETE')
        <button type="submit" onclick="return confirm('Remover cliente?')"
        style="background:none; border:none; cursor:pointer; color:#e53e3e; font-size:18px">
        <i class="fa-regular fa-trash-can"></i>
  </button>
</form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="3" style="color:#888; padding:24px 12px">Nenhum cliente cadastrado.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
@endsection