@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0" style="border-radius: 20px;">
                
                <div class="card-header bg-white border-bottom border-danger-subtle py-3">
                    <h2 class="h4 mb-0 text-center" style="color: #eba1c6; font-family: 'Georgia', serif;">
                         <span class="text-dark">{{ $product->name }}</span>
                    </h2>
                </div>
                
                <div class="card-body p-5">
                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf 
                        @method('PUT') <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Nombre de la Prenda</label>
                                <input type="text" name="name" class="form-control form-control-lg" 
                                       value="{{ $product->name }}" required 
                                       style="background-color: #ffffff; border: 1px solid #ffb6c1;">
                            </div>

                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-secondary">Precio ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text text-white fw-bold" style="background-color: #e7aeca; border: none;">$</span>
                                    <input type="number" step="0.01" name="price" class="form-control form-control-lg" 
                                           value="{{ $product->price }}" required
                                           style="border: 1px solid #ffb6c1;">
                                </div>
                            </div>

                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-secondary">Cantidad</label>
                                <input type="number" name="stock" class="form-control form-control-lg" 
                                       value="{{ $product->stock }}" required
                                       style="border: 1px solid #ffb6c1;">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Descripción</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      style="background-color: #ffffff; border: 1px solid #ffb6c1;">{{ $product->description }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Categoría</label>
                                <select name="category_id" class="form-select form-select-lg" required style="border: 1px solid #ffb6c1;">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Proveedor</label>
                                <select name="supplier_id" class="form-select form-select-lg" required style="border: 1px solid #ffb6c1;">
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" 
                                            {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-warning btn-lg text-white shadow-sm" style="font-weight: 600; border-radius: 50px; background-color: #da78bcce; border: none;">
                                <i class="bi bi-pencil-square me-2"></i>Actualizar Cambios
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-link text-secondary text-decoration-none text-center">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection