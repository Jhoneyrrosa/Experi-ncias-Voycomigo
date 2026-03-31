<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>VoyComigo Premium</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body{font-family:system-ui,Arial,sans-serif;margin:0;background:#f6f7fb;}
    header{background:#0ea5e9;color:#fff;padding:20px;}
    main{max-width:960px;margin:24px auto;background:#fff;border-radius:12px;padding:20px;box-shadow:0 6px 20px rgba(0,0,0,.06);}
    h1{margin:0 0 8px 0}
    .grid{display:grid;gap:12px;grid-template-columns:repeat(auto-fill,minmax(240px,1fr))}
    .card{border:1px solid #e5e7eb;border-radius:10px;padding:12px;background:#fff}
    .price{color:#0ea5e9;font-weight:700}
  </style>
</head>
<body>
  <header>
    <h1>🌟 VoyComigo Premium</h1>
    <p>Experiências exclusivas para membros logados</p>
  </header>

  <main>
    <p>Total de pacotes: {{ $packages->count() }}</p>

    <div class="grid">
      @forelse($packages as $package)
        <div class="card">
          <h3>{{ $package->title }}</h3>
          <p><strong>Destino:</strong> {{ $package->destination }}</p>
          <p>{{ $package->description }}</p>
          <p><strong>Duração:</strong> {{ $package->days }} dias</p>
          <p class="price">R$ {{ number_format($package->price, 2, ',', '.') }}</p>
        </div>
      @empty
        <p>Nenhum pacote cadastrado ainda.</p>
      @endforelse
    </div>
  </main>
</body>
</html>
