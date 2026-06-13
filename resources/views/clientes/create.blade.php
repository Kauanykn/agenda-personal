<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Novo Cliente</title>
  <style>
    body { font-family: sans-serif; max-width: 400px; margin: 40px auto; padding: 0 16px; }
    label { display: block; font-size: 13px; color: #888; margin-bottom: 4px; margin-top: 16px; }
    input, textarea {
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
  <h1 style="font-size:20px; font-weight:500; margin-bottom:8px">Novo cliente</h1>
  <a href="{{ route('clientes.index') }}" style="font-size:13px; color:#888">← Voltar</a>

  <form method="POST" action="{{ route('clientes.store') }}" style="margin-top: 24px">
    @csrf

    <label>Nome *</label>
    <input type="text" name="nome" value="{{ old('nome') }}" required>
    @error('nome') <span class="erro">{{ $message }}</span> @enderror

    <label>Telefone</label>
    <input type="text" name="telefone" value="{{ old('telefone') }}" placeholder="(11) 99999-9999">

    <label>Observações</label>
    <textarea name="observacoes" rows="3">{{ old('observacoes') }}</textarea>

    <div style="margin-top: 24px; display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary">Salvar cliente</button>
      <a href="{{ route('clientes.index') }}" class="btn">Cancelar</a>
    </div>
  </form>
</body>
</html>php