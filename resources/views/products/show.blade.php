@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-6">
    @if($product->image)
      <img src="{{ asset($product->image) }}" class="img-fluid rounded shadow-sm">
    @else
      <img src="https://via.placeholder.com/400x300" class="img-fluid rounded shadow-sm">
    @endif
  </div>
  <div class="col-md-6">
    <h2 class="fw-bold">{{ $product->name }}</h2>
    <p class="text-muted">{{ $product->description }}</p>
    <h4 class="text-success">${{ number_format($product->price, 0, ',', '.') }}</h4>

    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-3">
      @csrf
      <div class="input-group">
        <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px">
        <button type="submit" class="btn btn-primary">Agregar al carrito</button>
      </div>
    </form>
  </div>
</div>
@endsection
