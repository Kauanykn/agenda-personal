<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agenda Personal</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

   <nav style="background: #1e293b; padding: 12px 24px;">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px">
    <div style="font-size:22px; font-weight:600; color:#34d399">Agenda Personal</div>
    <a href="{{ route('agendamentos.create') }}" class="btn btn-primary"> <b>Novo agendamento</b> </a>
  </div>
  <div style="display:flex; gap:20px">
    <a href="{{ route('agendamentos.index') }}"
       class="{{ request()->routeIs('agendamentos.*') ? 'nav-ativo' : '' }}">Agenda</a>
    <a href="{{ route('clientes.index') }}"
       class="{{ request()->routeIs('clientes.*') ? 'nav-ativo' : '' }}">Clientes</a>
  </div>
  
</nav>

  <main>
    
    @yield('content')
  </main>

</body>
</html>