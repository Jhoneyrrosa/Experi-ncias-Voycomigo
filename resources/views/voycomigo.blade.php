<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>VoyComigo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body{font-family: system-ui, Arial, sans-serif; margin:0; background:#f6f7fb;}
    header{background:#0ea5e9; color:#fff; padding:24px;}
    main{max-width:1000px; margin:24px auto; background:#fff; border-radius:12px; padding:24px; box-shadow:0 6px 20px rgba(0,0,0,.06);}
    h1{margin:0 0 8px 0;}
    .tag{display:inline-block; background:#e0f2fe; color:#0369a1; padding:4px 10px; border-radius:999px; font-size:12px;}
    .grid{display:grid; gap:12px; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); margin-top:16px;}
    .card{border:1px solid #e5e7eb; border-radius:12px; padding:14px;}
    .card h3{margin:0 0 6px 0; font-size:16px}
    .button{display:inline-block; padding:10px 14px; background:#0ea5e9; color:#fff; border-radius:10px; text-decoration:none}
  </style>
</head>
<body>
  <header>
    <h1>🌎 VoyComigo</h1>
    <div class="tag">Brasil • Pacotes e Passagens ✈️</div>
  </header>

  <main>
    <p>Bem-vindo! Esta é a sua primeira página Blade. Em breve, vamos listar pacotes e destinos.</p>

    <h2>Destinos populares</h2>
    <div class="grid">
      <div class="card">
        <h3>Rio de Janeiro</h3>
        <p>Praias, Pão de Açúcar e Cristo Redentor.</p>
        <a href="#" class="button">Ver ofertas</a>
      </div>
      <div class="card">
        <h3>Foz do Iguaçu</h3>
        <p>Cataratas e natureza exuberante.</p>
        <a href="#" class="button">Ver ofertas</a>
      </div>
      <div class="card">
        <h3>Lençóis Maranhenses</h3>
        <p>Dunas e lagoas cristalinas.</p>
        <a href="#" class="button">Ver ofertas</a>
      </div>
    </div>
  </main>
</body>
</html>
