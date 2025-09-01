@extends('layouts.app')

@section('title', 'Editar Pacote')

@section('content')
  <h2>Editar Pacote</h2>

  @if ($errors->any())
    <div style="background:#fee2e2;color:#b91c1c;padding:10px;border-radius:6px;margin-bottom:12px;">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('packages.update', $package) }}">
    @csrf
    @method('PUT')

    <label for="title">Título</label>
    <input id="title" name="title" value="{{ old('title', $package->title) }}" required>

    <label for="destination">Destino</label>
    <input id="destination" name="destination" value="{{ old('destination', $package->destination) }}" required>

    <label for="description">Descrição</label>
    <textarea id="description" name="description">{{ old('description', $package->description) }}</textarea>

    <label for="price">Preço</label>
    <input id="price" type="number" step="0.01" name="price" value="{{ old('price', $package->price) }}" required>

    <label for="days">Dias</label>
    <input id="days" type="number" name="days" value="{{ old('days', $package->days) }}" required>

    <label for="image_url">Imagem (URL)</label>
    <input id="image_url" name="image_url" value="{{ old('image_url', $package->image_url) }}">

    <button type="submit">💾 Salvar</button>
  </form>
@endsection
