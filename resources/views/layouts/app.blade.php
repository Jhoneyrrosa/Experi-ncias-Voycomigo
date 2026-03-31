<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>@yield('title','VoyComigo')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="{{ asset('css/block.css') }}">
</head>
<body>
  <header>
    <h1>🌎 VoyComigo</h1>
    <nav>
      <a href="/">Início</a>
      <a href="/pacotes">Pacotes</a>
      <a href="/premium">Premium</a>
      @auth <a href="/pacotes/novo">+ Novo Pacote</a> @endauth
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer>
    <small>© {{ date('Y') }} VoyComigo</small>
  </footer>
</body>
</html>
