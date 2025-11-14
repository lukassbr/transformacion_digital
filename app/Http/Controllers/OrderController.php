<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Mostrar página de checkout
     */
    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $total = array_reduce($cart, function ($sum, $item) {
            return $sum + ($item['price'] * $item['quantity']);
        }, 0);

        return view('checkout.index', compact('cart', 'total'));
    }

    /**
     * Crear pedido y registrar pago simulado
     */
    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'El carrito está vacío.');
        }

        DB::beginTransaction();

        try {
            // Crear el pedido
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']),
                'status' => 'pendiente',
                'shipping_address' => $request->input('shipping_address', 'Sin dirección'),
            ]);

            // Crear los ítems del pedido
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Descontar stock
                $product = Product::find($item['id']);
                if ($product) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            // Crear pago simulado
            Payment::create([
                'order_id' => $order->id,
                'method' => 'Simulado',
                'amount' => $order->total,
                'status' => 'pagado',
                'transaction_id' => 'TX-' . strtoupper(uniqid()),
            ]);

            // Cambiar estado del pedido
            $order->update(['status' => 'pagado']);

            // Limpiar carrito
            session()->forget('cart');

            DB::commit();

            return redirect()->route('orders.my')->with('success', 'Pedido realizado con éxito.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ocurrió un error al procesar el pedido: ' . $e->getMessage());
        }
    }

    /**
     * Ver pedidos del usuario autenticado
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product', 'payment'])
            ->latest()
            ->get();

        return view('orders.my', compact('orders'));
    }
}
