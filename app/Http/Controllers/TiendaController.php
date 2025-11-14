<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class TiendaController extends Controller
{
    // Mostrar catálogo
    public function index()
    {
        $productos = Product::all();
        return view('tienda.index', compact('productos'));
    }

    // Agregar al carrito
    public function agregarAlCarrito($id)
    {
        $producto = Product::findOrFail($id);
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
        } else {
            $carrito[$id] = [
                'nombre' => $producto->name,
                'precio' => $producto->price,
                'cantidad' => 1,
            ];
        }

        session()->put('carrito', $carrito);
        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    // Mostrar carrito
    public function carrito()
    {
        $carrito = session()->get('carrito', []);
        return view('tienda.carrito', compact('carrito'));
    }

    // Eliminar un producto del carrito
    public function eliminarDelCarrito($id)
    {
        $carrito = session()->get('carrito', []);
        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }
        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    // Checkout
    public function checkout()
    {
        $carrito = session()->get('carrito', []);
        return view('tienda.checkout', compact('carrito'));
    }
}
