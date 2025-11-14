@extends('layouts.app')

@section('content')
<h2 class="text-center mb-4">Panel Administrativo</h2>

<div class="row text-center">
  <div class="col-md-4">
    <div class="card shadow-sm p-3">
      <h4>Inventario</h4>
      <a href="{{ route('admin.productos.index') }}" class="btn btn-primary">Gestionar Productos</a>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm p-3">
      <h4>Pedidos</h4>
      <a href="{{ route('admin.pedidos.index') }}" class="btn btn-primary">Ver Pedidos</a>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm p-3">
      <h4>Clientes (CRM)</h4>
      <a href="{{ route('admin.clientes.index') }}" class="btn btn-primary">Ver Clientes</a>
    </div>
  </div>
</div>
@endsection
