@extends('layouts.app')

@section('title', 'Pacotes VoyComigo')

@section('content')
  <h2>Pacotes disponíveis</h2>

  <div class="grid">
    @forelse($packages as $package)
      <div class="card">
        <h3>{{ $package->title }}</h3>
        <p><strong>Destino:</strong> {{ $package->destination }}</p>
        <p class="desc">{{ $package->description }}</p>
        <p><strong>Duração:</strong> {{ $package->days }} dias</p>
        <p class="price">R$ {{ number_format($package->price, 2, ',', '.') }}</p>
      </div>
    @empty
      <p>Nenhum pacote disponível.</p>
    @endforelse
  </div>
@endsection
