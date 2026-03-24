@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-white border-bottom border-danger-subtle py-3">
                    <h4 class="mb-0 text-center" style="color: #9f1c57;">
                        <i class="bi bi-arrow-left-right me-2"></i>Registrar Movimiento
                    </h4>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm border-0 mb-4" style="background-color: #f8d7da;">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('movements.store') }}" method="POST">
                        @csrf 
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Selecciona la Prenda</label>
                            <select name="product_id" class="form-select form-select-lg" required>
                                <option value="">Elige una opción...</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} (Stock actual: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Tipo</label>
                                <select name="type" class="form-select form-select-lg" required>
                                    <option value="entrada">📥 Entrada (Compra)</option>
                                    <option value="salida">📤 Salida (Venta)</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary">Cantidad</label>
                                <input type="number" name="quantity" class="form-control form-control-lg" min="1" placeholder="Ej: 5" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-2">
                            <button type="submit" class="btn btn-primary btn-lg text-white fw-bold">
                                <i class="bi bi-check-circle-fill me-2"></i>Registrar Operación
                            </button>
                            <a href="{{ route('movements.index') }}" class="btn btn-light text-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection