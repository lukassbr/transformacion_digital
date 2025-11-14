@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">Finalizar Compra</h2>

@if(empty($carrito))
  <p class="text-center">No hay productos para pagar.</p>
@else
  <div class="card shadow-sm p-4">
    <p>Gracias por tu compra. Este es un ejemplo de checkout sin pasarela de pago.</p>
    <p>Tu pedido se ha registrado correctamente.</p>
  </div>
@endif
@endsection
