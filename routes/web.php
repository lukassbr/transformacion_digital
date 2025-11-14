<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\TiendaController;

use App\Http\Controllers\CRM\CustomerController;
use App\Http\Controllers\CRM\AuthController;


use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\ClienteController;

/*
|--------------------------------------------------------------------------
| FRONTEND DE TIENDA
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', [TiendaController::class, 'index'])->name('inicio');

// Carrito
Route::get('/carrito', [TiendaController::class, 'carrito'])->name('carrito');
Route::get('/agregar/{id}', [TiendaController::class, 'agregarAlCarrito'])->name('agregar.carrito');
Route::get('/eliminar/{id}', [TiendaController::class, 'eliminarDelCarrito'])->name('eliminar.carrito');

// Checkout
Route::get('/checkout', [TiendaController::class, 'checkout'])->name('checkout');


/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS - USUARIOS LOGUEADOS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/mis-pedidos', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/order/place', [OrderController::class, 'placeOrder'])->name('order.place');
});


/*
|--------------------------------------------------------------------------
| PANEL ADMINISTRATIVO
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // Productos
        Route::resource('productos', ProductoController::class);

        // Pedidos
        Route::get('pedidos', [PedidoController::class, 'index'])->name('pedidos.index');

        // Clientes
        Route::get('clientes', [ClienteController::class, 'index'])->name('clientes.index');
    });
