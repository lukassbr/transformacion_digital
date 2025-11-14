@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">Catálogo de Productos</h2>
<div class="row">
  @foreach($productos as $producto)
  <div class="col-md-4 mb-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">{{ $producto->name }}</h5>
        <p class="card-text text-muted">{{ $producto->description }}</p>
        <p class="fw-bold">${{ number_format($producto->price, 0, ',', '.') }}</p>
        <a href="{{ route('agregar.carrito', $producto->id) }}" class="btn btn-success w-100">Agregar al carrito</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
