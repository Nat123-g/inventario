<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'product_id', 
        'type',      // Será 'entrada' o 'salida'
        'quantity',  // Cuántos entran o salen
        'date'       // Fecha del movimiento (opcional, usare created_at por defecto)
    ];

    // Relación: Un movimiento pertenece a un Producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}