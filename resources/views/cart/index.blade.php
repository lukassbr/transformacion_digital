@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Tu carrito</h2>

@if(empty($cart))
  <p>No tienes productos en el carrito.</p>
@else
  <table class="table align-middle">
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Total</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @foreach($cart as $item)
        <tr>
          <td>{{ $item['name'] }}</td>
          <td>
            <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-inline">
              @csrf
              <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control d-inline w-50">
              <button class="btn btn-sm btn-outline-success">Actualizar</button>
            </form>
          </td>
          <td>${{ number_format($item['price'], 0, ',', '.') }}</td>
          <td>${{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
          <td><a href="{{ route('cart.remove', $item['id']) }}" class="btn btn-sm btn-danger">Eliminar</a></td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="d-flex justify-content-between align-items-center">
    <h4 class="fw-bold">Total: ${{ number_format($total, 0, ',', '.') }}</h4>
    <div>
      <a href="{{ route('cart.clear') }}" class="btn btn-outline-danger">Vaciar carrito</a>
      <a href="{{ route('checkout') }}" class="btn btn-success">Ir al pago</a>
    </div>
  </div>
@endif
@endsection
