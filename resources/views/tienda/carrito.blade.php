@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">Tu Carrito</h2>

@if(empty($carrito))
  <p class="text-center">Tu carrito está vacío.</p>
@else
  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @php $total = 0; @endphp
      @foreach($carrito as $id => $item)
        @php $subtotal = $item['precio'] * $item['cantidad']; $total += $subtotal; @endphp
        <tr>
          <td>{{ $item['nombre'] }}</td>
          <td>${{ number_format($item['precio'], 0, ',', '.') }}</td>
          <td>{{ $item['cantidad'] }}</td>
          <td>${{ number_format($subtotal, 0, ',', '.') }}</td>
          <td>
            <a href="{{ route('eliminar.carrito', $id) }}" class="btn btn-danger btn-sm">Eliminar</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="text-end">
    <h4>Total: ${{ number_format($total, 0, ',', '.') }}</h4>
    <a href="{{ route('checkout') }}" class="btn btn-primary">Proceder al Pago</a>
  </div>
@endif
@endsection
