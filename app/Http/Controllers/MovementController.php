<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;   
use App\Models\Movement;  
class MovementController extends Controller
{
   
    public function index()
    {
        //ORDEN DE MOVIMIENTOS: El más reciente primero
        $movements = Movement::with('product')->latest()->get();
        
        return view('movements.index', compact('movements'));//
    }

    
    public function create()
    {
        $products = Product::all();
        return view('movements.create', compact('products'));//
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'type' => 'required', // entrada o salida
            'quantity' => 'required|integer|min:1',
        ]);

        // Busco el producto
        $product = Product::find($request->product_id);

        // --- LÓGICA DE STOCK ---
        if ($request->type == 'salida') {
            // se valida que haya suficiente stock antes de restar
            if ($request->quantity > $product->stock) {
                return back()->withErrors(['quantity' => '¡No hay suficiente stock para esta salida!']);
            }
            $product->stock -= $request->quantity; // Restamos
        } else {
            $product->stock += $request->quantity; // Sumamos (entrada)
        }
        
        // Guardamos los cambios en el producto
        $product->save();

        // Guardamos el registro del movimiento (El historial)
        Movement::create($request->all());

        return redirect()->route('products.index'); // Nos devuelve al inventario para ver el cambio//
    }

   
    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        //
    }

   
    public function destroy(string $id)
    {
        //
    }
}
