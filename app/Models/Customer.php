<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name','email','phone','address','rut'];

    public function notes(){ return $this->hasMany(ContactNote::class); }
}
