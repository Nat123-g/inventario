@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0" style="border-radius: 20px;">
                <div class="card-header bg-white border-bottom border-danger-subtle py-3">
                    <h2 class="h4 mb-0 text-center" style="color: #d63384; font-family: 'Georgia', serif;">
                        ✨ Registrar Nueva Prenda
                    </h2>
                </div>
                
                <div class="card-body p-5">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf 
                        
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Nombre de la Prenda</label>
                                <input type="text" name="name" class="form-control form-control-lg" placeholder="Ej: Vestido Floral" required 
                                       style="background-color: #fff0f5; border: 1px solid #ffb6c1;">
                            </div>

                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-secondary">Precio ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text text-white fw-bold" style="background-color: #ff69b4; border: none;">$</span>
                                    <input type="number" step="0.01" name="price" class="form-control form-control-lg" required
                                           style="border: 1px solid #ffb6c1;">
                                </div>
                            </div>

                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-secondary">Cantidad</label>
                                <input type="number" name="stock" class="form-control form-control-lg" required
                                       style="border: 1px solid #ffb6c1;">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Descripción (Opcional)</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Detalles como talla, tela, colección..." 
                                      style="background-color: #fff0f5; border: 1px solid #ffb6c1;"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Categoría</label>
                                <select name="category_id" class="form-select form-select-lg" required style="border: 1px solid #ffb6c1;">
                                    <option value="">Selecciona una opción...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Proveedor</label>
                                <select name="supplier_id" class="form-select form-select-lg" required style="border: 1px solid #ffb6c1;">
                                    <option value="">Selecciona una opción...</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg text-white shadow-sm" style="font-weight: 600; border-radius: 50px;">
                                <i class="bi bi-heart-fill me-2"></i>Guardar en Inventario
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-link text-secondary text-decoration-none text-center">
                                Cancelar operación
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection