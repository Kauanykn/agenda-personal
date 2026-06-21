@extends('layouts.app')

@section('content')
  <h1 style="font-size:20px; font-weight:500; margin-bottom:8px">Editar agendamento</h1>
  <a href="{{ route('agendamentos.index') }}" style="font-size:13px; color:#888">← Voltar</a>

  <form method="POST" action="{{ route('agendamentos.update', $agendamento) }}" style="margin-top:24px; max-width:500px">
    @csrf
    @method('PUT')

    <label>Cliente</label>
    <select name="cliente_id" required>
      @foreach($clientes as $cliente)
        <option value="{{ $cliente->id }}"
          {{ $agendamento->cliente_id == $cliente->id ? 'selected' : '' }}>
          {{ $cliente->nome }}
        </option>
      @endforeach
    </select>
    @error('cliente_id') <span class="erro">{{ $message }}</span> @enderror

    <label>Data</label>
    <input type="date" name="data" required
           value="{{ $agendamento->data->format('Y-m-d') }}">
    @error('data') <span class="erro">{{ $message }}</span> @enderror

    <label>Hora</label>
    <input type="time" name="hora" required
           value="{{ $agendamento->hora }}">
    @error('hora') <span class="erro">{{ $message }}</span> @enderror

    <label>Tipo de treino</label>
    <select name="tipo_treino">
      @foreach(['Musculação', 'Funcional', 'Cardio', 'Alongamento'] as $tipo)
        <option {{ $agendamento->tipo_treino == $tipo ? 'selected' : '' }}>
          {{ $tipo }}
        </option>
      @endforeach
    </select>

    <label>Status</label>
    <select name="status">
      @foreach(['confirmado', 'cancelado', 'concluido'] as $status)
        <option value="{{ $status }}"
          {{ $agendamento->status == $status ? 'selected' : '' }}>
          {{ ucfirst($status) }}
        </option>
      @endforeach
    </select>

    <label>Observações</label>
    <textarea name="observacoes" rows="3">{{ $agendamento->observacoes }}</textarea>

    <div style="margin-top:24px; display:flex; gap:8px">
      <button type="submit" class="btn btn-primary">Salvar alterações</button>
      <a href="{{ route('agendamentos.index') }}" class="btn">Cancelar</a>
    </div>
  </form>
@endsection