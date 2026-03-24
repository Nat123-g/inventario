@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>👚 Inventario de Ropa</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nueva Prenda
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Prenda</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="fw-bold text-secondary">{{ $product->name }}</td>
                            <td class="text-success fw-bold">${{ $product->price }}</td>
                            
                            <td>
                                @if($product->stock < 5)
                                    <span class="badge bg-danger rounded-pill">¡Solo {{ $product->stock }}!</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill">{{ $product->stock }} unid.</span>
                                @endif
                            </td>

                            <td><i class="bi bi-tag-fill text-muted me-1"></i>{{ $product->category->name }}</td>
                            <td><i class="bi bi-truck text-muted me-1"></i>{{ $product->supplier->name }}</td>

                            <<td class="text-end">
    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm" title="Editar">
        <i class="bi bi-pencil-fill"></i>
    </a>
    
    {{-- BOTÓN ELIMINAR (OCULTO)
    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar esta prenda?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
            <i class="bi bi-trash-fill"></i>
        </button>
    </form> // eliminar prendas puede causar problemas de integridad referencial, por eso lo ocultopor ahora. Si se necesita eliminar, se puede hacer desde la base de datos 
    --}} 
</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection