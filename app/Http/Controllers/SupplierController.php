<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
class SupplierController extends Controller
{
   
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));//
    }

    public function create()
    {
       return view('suppliers.create'); //
    }

   
    public function store(Request $request)
    {
        // 1. Validar (Que no esté vacío)
        $request->validate([
            'name' => 'required',
        ]); 

       

        // 2. Guardar 
        Supplier::create($request->all());

        // 3. Redirigir
        return redirect()->route('suppliers.index');
}
   
    public function show(string $id)
    {
        //
    }

    
    public function edit(string $id)
    {
        $supplier = Supplier::find($id);
        return view('suppliers.edit', compact('supplier'));//
    }

   
    public function update(Request $request, string $id)
    {
       // Validamos
        $request->validate([
            'name' => 'required',
        ]);

        // Buscamos al proveedor viejo
        $supplier = Supplier::find($id);

        // Actualizamos todos los datos (nombre y teléfono)
        $supplier->update($request->all());

        // Nos devolvemos a la lista
        return redirect()->route('suppliers.index'); //
    }

  
    public function destroy(string $id)
    {
        //
    }
}
