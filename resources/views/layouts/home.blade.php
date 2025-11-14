@extends('layouts.app')

@section('content')
<div class="text-center mt-4">
  <h1 class="fw-bold">Bienvenido a Sabores del Bosque</h1>
  <p class="lead">Productos artesanales de calidad, directamente desde la naturaleza.</p>
  <a href="{{ route('productos.index') }}" class="btn btn-success mt-3">Ver catálogo</a>
</div>
@endsection
