<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['sku','name','descripcion','price','stock','image','active'];

    public function orderItems(){ return $this->hasMany(OrderItem::class); }
    public function stockMovements(){ return $this->hasMany(SotckMovement::class); }
}
