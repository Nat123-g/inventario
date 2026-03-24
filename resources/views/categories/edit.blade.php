@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0" style="border-radius: 20px;">
                
                <div class="card-header bg-white border-bottom border-danger-subtle py-3">
                    <h2 class="h4 mb-0 text-center" style="color: #d63384; font-family: 'Georgia', serif;">
                        Editar Categoría
                    </h2>
                </div>
                
                <div class="card-body p-5">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Nombre</label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                   value="{{ $category->name }}" required 
                                   style="background-color: #fff0f5; border: 1px solid #ffb6c1;">
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-warning btn-lg text-white shadow-sm" style="font-weight: 600; border-radius: 50px; border:none; background-color: #ffca28;">
                                <i class="bi bi-pencil-square me-2"></i>Guardar Cambios
                            </button>
                            <a href="{{ route('categories.index') }}" class="btn btn-link text-secondary text-decoration-none text-center">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection