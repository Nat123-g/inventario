<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{

    public function index()
    {
      
       
        $categories = Category::all();
        
        
        return view('categories.index', compact('categories'));
        //
    }

    
    public function create()
    {
        return view('categories.create');
        
    }


    public function store(Request $request)
    {
       // 1. Validar (Que no esté vacío)
        $request->validate([
            'name' => 'required',
        ]);

        // 2. Guardar en Base de Datos
        Category::create($request->all());

        // 3. Devolver a la lista principal
        return redirect()->route('categories.index');
     //
    }

   
    public function show(string $id)
    {
        //
    }

    
    public function edit(string $id)
    {
       $category = Category::find($id);
        return view('categories.edit', compact('category')); //
    }

    public function update(Request $request, string $id)
    {
       // Valido
        $request->validate(['name' => 'required']);

        // Busco la categoría
        $category = Category::find($id);

        // Actualiza
        $category->update($request->all()); //
        return redirect()->route('categories.index');
    }

  
}
