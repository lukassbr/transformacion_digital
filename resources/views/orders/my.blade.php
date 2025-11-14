@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Mis pedidos</h2>

@if($orders->isEmpty())
  <p>No has realizado pedidos todavía.</p>
@else
  @foreach($orders as $order)
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Pedido #{{ $order->id }}</h5>
        <p><strong>Estado:</strong> 
          <span class="badge bg-{{ $order->status === 'pagado' ? 'success' : ($order->status === 'pendiente' ? 'warning' : 'secondary') }}">
            {{ ucfirst($order->status) }}
          </span>
        </p>
        <p><strong>Total:</strong> ${{ number_format($order->total, 0, ',', '.') }}</p>
        <p><strong>Dirección:</strong> {{ $order->shipping_address }}</p>

        <table class="table mt-3">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Cantidad</th>
              <th>Precio</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
              <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->price, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <p class="text-muted">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
      </div>
    </div>
  @endforeach
@endif
@endsection
