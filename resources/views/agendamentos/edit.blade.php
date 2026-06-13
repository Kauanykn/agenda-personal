<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Agendamento</title>
  <style>
    body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 16px; }
    label { display: block; font-size: 13px; color: #888; margin-bottom: 4px; margin-top: 16px; }
    input, select, textarea {
      width: 100%; padding: 8px 10px; border: 1px solid #ddd;
      border-radius: 6px; font-size: 14px; box-sizing: border-box;
    }
    .btn { padding: 8px 20px; border-radius: 6px; border: 1px solid #ddd;
           cursor: pointer; font-size: 14px; text-decoration: none; }
    .btn-primary { background: #3B8BD4; color: #fff; border-color: #3B8BD4; }
    .erro { color: red; font-size: 12px; margin-top: 4px; }
  </style>
</head>
<body>
  <h1 style="font-size:20px; font-weight:500; margin-bottom:8px">Editar agendamento</h1>
  <a href="{{ route('agendamentos.index') }}" style="font-size:13px; color:#888">← Voltar</a>

  <form method="POST" action="{{ route('agendamentos.update', $agendamento) }}" style="margin-top: 24px">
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

    <div style="margin-top: 24px; display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary">Salvar alterações</button>
      <a href="{{ route('agendamentos.index') }}" class="btn">Cancelar</a>
    </div>
  </form>
</body>
</html>