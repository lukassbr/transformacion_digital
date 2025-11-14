@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">Agregar Producto</h2>

<form method="POST" action="{{ route('admin.productos.store') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="description" class="form-control"></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" name="price" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Stock</label>
    <input type="number" name="stock" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-success">Guardar</button>
</form>
@endsection
