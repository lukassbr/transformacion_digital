<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index(){
        $cart = session('cart', []);
        $total = array_reduce($cart, fn($sum,$i)=> $sum + ($i['price']*$i['quantity']),0);
        return view('cart.index', compact('cart','total'));
    }

    public function add(Request $r,$id){
        $product = Product::findOrFail($id);
        $q = max(1,(int)$r->quantity);
        $cart = session('cart', []);
        if(isset($cart[$id])) $cart[$id]['quantity'] += $q;
        else $cart[$id] = ['id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'quantity' => $q, 'image' => $product->image];
        session(['cart' => $cart]);
        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $r,$id){
        $cart = session('cart',[]);
        if(isset($cart[$id])){ $cart[$id]['quantity'] = max(1,(int)$r->quantity); session(['cart'=>$cart]); }
        return back();
    }

    public function remove($id){
        $cart = session('cart',[]);
        if(isset($cart[$id])){ unset($cart[$id]); session(['cart'=>$cart]); }
        return back();
    }

    public function clear(){ session()->forget('cart'); return redirect()->route('productos.index'); }
}

