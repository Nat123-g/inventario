<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // 1. Campos que permitimos guardar
    protected $fillable = [
        'name', 
        'description', 
        'price', 
        'stock', 
        'category_id', 
        'supplier_id',
    ];

    // 2. Relación: Un producto "pertenece a" una Categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // 3. Relación: Un producto "pertenece a" un Proveedor
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}