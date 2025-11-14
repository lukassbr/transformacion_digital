<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::count();
        $orders = Order::count();
        $customers = User::where('role', '!=', 'admin')->count();

        return view('admin.dashboard', compact('products', 'orders', 'customers'));
    }

    public function products()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    public function orders()
    {
        $orders = Order::all();
        return view('admin.orders', compact('orders'));
    }

    public function customers()
    {
        $customers = User::where('role', '!=', 'admin')->get();
        return view('admin.customers', compact('customers'));
    }
}
