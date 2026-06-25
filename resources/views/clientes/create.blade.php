@extends('layouts.app')

@section('content')
  <h1 style="font-size:20px; font-weight:500; margin-bottom:8px">Novo cliente</h1>
  <a href="{{ route('clientes.index') }}" style="font-size:13px; color:#888">← Voltar</a>

  <form method="POST" action="{{ route('clientes.store') }}" style="margin-top:24px; max-width:400px">
    @csrf

    <label>Nome *</label>
    <input type="text" name="nome" value="{{ old('nome') }}" required>
    @error('nome') <span class="erro">{{ $message }}</span> @enderror

    <label>Telefone</label>
    <input type="text" name="telefone" value="{{ old('telefone') }}" placeholder="(11) 99999-9999">

    <label>Observações</label>
    <textarea name="observacoes" rows="3">{{ old('observacoes') }}</textarea>

    <div style="margin-top:24px; display:flex; gap:8px">
      <button type="submit" class="btn btn-primary"> <b>Salvar cliente</b> </button>
      <a href="{{ route('clientes.index') }}" class="btn"> <b>Cancelar</b> </a>
    </div>
  </form>
@endsection