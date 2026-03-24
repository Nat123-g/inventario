@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>🤝Proveedores</h1>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Nuevo Proveedor
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Empresa / Nombre</th>
                        <th>Contacto</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->id }}</td>
                            <td class="fw-bold text-secondary">{{ $supplier->name }}</td>
                            <td>
                                <i class="bi bi-whatsapp text-success me-1"></i> {{ $supplier->phone }}
                            </td>
                           <td class="text-end">
    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm">
        <i class="bi bi-pencil-fill"></i>
    </a>
    
    {{-- BOTÓN ELIMINAR (OCULTO)
    <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Dejar de trabajar con este proveedor?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="bi bi-trash-fill"></i>
        </button>
    </form>
    --}}
</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection