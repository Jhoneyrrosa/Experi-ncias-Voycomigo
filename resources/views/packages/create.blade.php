@extends('layouts.app')

@section('title', 'Novo Pacote')

@section('content')
  <a href="{{ route('packages.index') }}">← Voltar</a>
  <h2>Novo Pacote</h2>

  @if ($errors->any())
    <div style="background:#fee2e2;color:#b91c1c;padding:10px;border-radius:6px;margin-bottom:12px;">
      Corrija os campos em vermelho.
    </div>
  @endif

  <form method="POST" action="{{ route('packages.store') }}">
    @csrf

    <label for="title">Título</label>
    <input id="title" name="title" value="{{ old('title') }}" required>
    @error('title') <div class="err">{{ $message }}</div> @enderror

    <label for="destination">Destino</label>
    <input id="destination" name="destination" value="{{ old('destination') }}" required>
    @error('destination') <div class="err">{{ $message }}</div> @enderror

    <label for="description">Descrição</label>
    <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
    @error('description') <div class="err">{{ $message }}</div> @enderror

    <div class="row">
      <div>
        <label for="price">Preço (ex: 1999.90)</label>
        <input id="price" name="price" type="number" step="0.01" value="{{ old('price') }}" required>
        @error('price') <div class="err">{{ $message }}</div> @enderror
      </div>
      <div>
        <label for="days">Dias (ex: 5)</label>
        <input id="days" name="days" type="number" step="1" value="{{ old('days') }}" required>
        @error('days') <div class="err">{{ $message }}</div> @enderror
      </div>
    </div>

    <label for="image_url">URL da imagem (opcional)</label>
    <input id="image_url" name="image_url" value="{{ old('image_url') }}">
    @error('image_url') <div class="err">{{ $message }}</div> @enderror

    <button type="submit">💾 Salvar</button>
  </form>
@endsection
