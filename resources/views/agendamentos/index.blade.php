@extends('layouts.app')

@section('content')
  

  @if(session('sucesso'))
    <p class="sucesso">{{ session('sucesso') }}</p>
  @endif

  <table>
  <thead>
    <tr>
      <th>Cliente</th>
      <th>Data</th>
      <th>Hora</th>
      <th>Treino</th>
      <th>Status</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    @forelse($agendamentos as $ag)
    <tr>
      <td><strong>{{ $ag->cliente->nome }}</strong></td>
      <td>{{ $ag->data->format('d/m/Y') }}</td>
      <td>{{ $ag->hora }}</td>
      <td>{{ $ag->tipo_treino }}</td>
      <td><span class="badge {{ $ag->status }}">{{ ucfirst($ag->status) }}</span></td>
      <td style="display:flex; gap:12px; align-items:center">
        <a href="{{ route('agendamentos.edit', $ag) }}" title="Editar"
           style="color:#34d399; font-size:20px; text-decoration:none">
          <i class="fa-solid fa-user-pen"></i></a>
        <form method="POST" action="{{ route('agendamentos.destroy', $ag) }}">
          @csrf @method('DELETE')
          <button type="submit" onclick="return confirm('Remover?')"
            style="background:none; border:none; cursor:pointer; color:#e53e3e; font-size:20px">
            <i class="fa-regular fa-trash-can"></i>
          </button>
        </form>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="6" style="color:#64748b; padding:24px 16px">Nenhum agendamento futuro.</td>
    </tr>
    @endforelse
  </tbody>
</table>
@endsection