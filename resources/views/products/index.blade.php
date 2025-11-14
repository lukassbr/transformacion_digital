@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">Gestión de Productos</h2>
<a href="{{ route('admin.productos.create') }}" class="btn btn-success mb-3">+ Agregar Producto</a>

<table class="table table-bordered">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Precio</th>
      <th>Stock</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($productos as $producto)
    <tr>
      <td>{{ $producto->id }}</td>
      <td>{{ $producto->name }}</td>
      <td>${{ number_format($producto->price, 0, ',', '.') }}</td>
      <td>{{ $producto->stock }}</td>
      <td>
        <form action="{{ route('admin.productos.destroy', $producto->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button class="btn btn-danger btn-sm">Eliminar</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
