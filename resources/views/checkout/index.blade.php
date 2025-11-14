@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Finalizar compra</h2>

<form action="{{ route('order.place') }}" method="POST">
  @csrf

  <div class="mb-3">
    <label class="form-label fw-bold">Dirección de envío</label>
    <input type="text" name="shipping_address" class="form-control" placeholder="Ej: Calle Los Arrayanes 123, Pucón" required>
  </div>

  <h5 class="mt-4">Resumen del pedido</h5>
  <table class="table mt-3">
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($cart as $item)
        <tr>
          <td>{{ $item['name'] }}</td>
          <td>{{ $item['quantity'] }}</td>
          <td>${{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <h4 class="text-end">Total: ${{ number_format($total, 0, ',', '.') }}</h4>

  <div class="text-end mt-4">
    <button type="submit" class="btn btn-success">Confirmar pedido</button>
  </div>
</form>
@endsection
