<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;   // Importamos para contar
use App\Models\Category;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Cuenta cuántas cosas tengo en la BD
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        
        // 2. Cuenta productos con stock bajo (menos de 5) para avisar
        $lowStock = Product::where('stock', '<', 5)->count();

        // 3. Enviamos esos números a la vista 'welcome'
        return view('welcome', compact('totalProducts', 'totalCategories', 'totalSuppliers', 'lowStock'));
    }
}