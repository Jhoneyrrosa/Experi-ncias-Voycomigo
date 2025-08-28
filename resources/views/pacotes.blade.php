<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="{{ asset('css/block.css') }}">
  <title>Pacotes VoyComigo</title>

</head>
<body>
  <h1>🌎 Pacotes disponíveis</h1>
  <div class="grid">
    @foreach($packages as $package)
      <div class="card">
        <h2>{{ $package->title }}</h2>
        <p><strong>Destino:</strong> {{ $package->destination }}</p>
        <p>{{ $package->description }}</p>
        <p><strong>Duração:</strong> {{ $package->days }} dias</p>
        <p class="price">R$ {{ number_format($package->price, 2, ',', '.') }}</p>
      </div>
    @endforeach
  </div>
</body>
</html>
