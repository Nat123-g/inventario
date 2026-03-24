@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6"> <div class="card shadow-lg border-0" style="border-radius: 20px;">
                
                <div class="card-header bg-white border-bottom border-danger-subtle py-3">
                    <h2 class="h4 mb-0 text-center" style="color: #d63384; font-family: 'Georgia', serif;">
                        ✨ Nueva Categoría
                    </h2>
                </div>
                
                <div class="card-body p-5">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf 
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Nombre de la Categoría</label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                   placeholder="Ej: Accesorios, Zapatos..." required 
                                   style="background-color: #fff0f5; border: 1px solid #ffb6c1;">
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg text-white shadow-sm" style="font-weight: 600; border-radius: 50px;">
                                <i class="bi bi-heart-fill me-2"></i>Crear Categoría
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