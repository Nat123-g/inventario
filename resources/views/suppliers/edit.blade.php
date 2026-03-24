@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0" style="border-radius: 20px;">
                
                <div class="card-header bg-white border-bottom border-danger-subtle py-3">
                    <h2 class="h4 mb-0 text-center" style="color: #d63384; font-family: 'Georgia', serif;">
                        Editar Proveedor
                    </h2>
                </div>
                
                <div class="card-body p-5">
                    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                        @csrf 
                        @method('PUT') <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Nombre de la Empresa</label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                   value="{{ $supplier->name }}" required 
                                   style="background-color: #ffffff; border: 1px solid #ffb6c1;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Teléfono / WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text text-white" style="background-color: #25d366; border: none;">
                                    <i class="bi bi-whatsapp"></i>
                                </span>
                                <input type="text" name="phone" class="form-control form-control-lg" 
                                       value="{{ $supplier->phone }}" required
                                       style="border: 1px solid #ffb6c1;">
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-warning btn-lg text-white shadow-sm" style="font-weight: 600; border-radius: 50px; border:none; background-color: #d167a5e7;">
                                <i class="bi bi-pencil-square me-2"></i>Actualizar Datos
                            </button>
                            <a href="{{ route('suppliers.index') }}" class="btn btn-link text-secondary text-decoration-none text-center">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection