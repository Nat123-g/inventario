<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;

class ProductController extends Controller
{
   
    public function index()
    {
       // Traemos todos los productos
        $products = Product::all();
        return view('products.index', compact('products')); //
}

   
    public function create()
    {
       // 1. Busco las listas para el menú desplegable
    $categories = Category::all();
    $suppliers = Supplier::all();

    // 2. Abro la vista enviándole esas listas
    return view('products.create', compact('categories', 'suppliers')); //
    }

    public function store(Request $request)
    {
        // Validamos que todo venga correcto
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id', // Verifica que la categoría exista
            'supplier_id' => 'required|exists:suppliers,id', // Verifica que el proveedor exista
        ]);

        // Guardamos
        Product::create($request->all());

        return redirect()->route('products.index');//
    }

    
    public function show(string $id)
    {
        //
    }

   
    public function edit(string $id)
    {
       $product = Product::find($id);
        
        // ¡OJO! Necesitamos las listas de nuevo para los desplegables
        $categories = Category::all();
        $suppliers = Supplier::all(); //
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }


    public function update(Request $request, string $id)
    {
      $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required',
            'supplier_id' => 'required',
        ]);

        $product = Product::find($id);
        $product->update($request->all());

        return redirect()->route('products.index');  //
    }

 
}