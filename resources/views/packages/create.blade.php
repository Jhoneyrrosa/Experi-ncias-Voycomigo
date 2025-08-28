<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Novo Pacote — VoyComigo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body{font-family:system-ui,Arial,sans-serif;background:#f6f7fb;margin:0;padding:20px}
    .wrap{max-width:720px;margin:0 auto;background:#fff;border-radius:12px;padding:20px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
    label{display:block;margin:12px 0 6px}
    input,textarea{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}
    button{margin-top:14px;padding:10px 14px;border:0;background:#0ea5e9;color:#fff;border-radius:10px;cursor:pointer}
    .err{color:#b91c1c;font-size:14px;margin-top:4px}
    .row{display:grid;gap:12px;grid-template-columns:1fr 1fr}
    a{display:inline-block;margin-bottom:14px}
  </style>
</head>
<body>
  <div class="wrap">
    <a href="/pacotes">← Voltar</a>
    <h1>Novo pacote</h1>

    @if ($errors->any())
      <div class="err">Corrija os campos em vermelho.</div>
    @endif

    <form method="POST" action="{{ route('packages.store') }}">
      @csrf

      <label>Título</label>
      <input name="title" value="{{ old('title') }}" required>
      @error('title') <div class="err">{{ $message }}</div> @enderror

      <label>Destino</label>
      <input name="destination" value="{{ old('destination') }}" required>
      @error('destination') <div class="err">{{ $message }}</div> @enderror

      <label>Descrição</label>
      <textarea name="description" rows="4">{{ old('description') }}</textarea>
      @error('description') <div class="err">{{ $message }}</div> @enderror

      <div class="row">
        <div>
          <label>Preço (ex: 1999.90)</label>
          <input name="price" type="number" step="0.01" value="{{ old('price') }}" required>
          @error('price') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div>
          <label>Dias (ex: 5)</label>
          <input name="days" type="number" step="1" value="{{ old('days') }}" required>
          @error('days') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <label>URL da imagem (opcional)</label>
      <input name="image_url" value="{{ old('image_url') }}">
      @error('image_url') <div class="err">{{ $message }}</div> @enderror

      <button type="submit">Salvar</button>
    </form>
  </div>
</body>
</html>
