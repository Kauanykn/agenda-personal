<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Clientes</title>
  <style>
    body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 0 16px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #eee; }
    th { font-size: 12px; color: #888; }
    .btn { padding: 6px 12px; border-radius: 6px; border: 1px solid #ddd;
           cursor: pointer; font-size: 13px; text-decoration: none; }
    .btn-primary { background: #3B8BD4; color: #fff; border-color: #3B8BD4; }
  </style>
</head>
<body>
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px">
    <h1 style="font-size:20px; font-weight:500">Clientes</h1>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">+ Novo cliente</a>
  </div>

  <a href="{{ route('agendamentos.index') }}" style="font-size:13px; color:#888">← Ir para agenda</a>

  @if(session('sucesso'))
    <p style="color:green; margin: 16px 0">{{ session('sucesso') }}</p>
  @endif

  <table style="margin-top: 16px">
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
          <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn" onclick="return confirm('Remover cliente?')">Remover</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="3" style="color:#888; padding: 24px 12px">Nenhum cliente cadastrado.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>