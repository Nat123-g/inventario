@extends('layouts.app')

@section('content')

    <div class="text-center mb-5">
       
        <h1 class="display-4" style="color: #ffffff; font-family: 'Georgia', serif; font-weight: bold;">
         Bienvenido a Naty's Boutique
        </h1>
    </div>

    <div class="row mb-5">
        
        <div class="col-md-4">
         
            <div class="card shadow border-0 h-100" style="background: linear-gradient(135deg, #ea97ff 0%, #eb9e9e 100%); border-radius: 15px;">
                <div class="card-body text-center p-4">
                    <i class="bi bi-handbag-fill text-white display-4 mb-3"></i>
                    <h5 class="text-white text-uppercase" style="letter-spacing: 1px;">Prendas en Stock</h5>
                    <h2 class="display-3 fw-bold text-white">{{ $totalProducts }}</h2>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm mt-2 rounded-pill text-danger fw-bold px-3">Ver Inventario</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 h-100" style="background: linear-gradient(135deg, #ea97ff 0%, #eb9e9e 100%); border-radius: 15px;">
                <div class="card-body text-center p-4">
                    <i class="bi bi-tags-fill text-white display-4 mb-3"></i>
                    <h5 class="text-white text-uppercase" style="letter-spacing: 1px;">Categorías</h5>
                    <h2 class="display-3 fw-bold text-white">{{ $totalCategories }}</h2>
                    <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm mt-2 rounded-pill text-primary fw-bold px-3">Gestionar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 h-100" style="background: linear-gradient(135deg, #ea97ff 0%, #eb9e9e 100%); border-radius: 15px;">
                <div class="card-body text-center p-4">
                    <i class="bi bi-truck text-white display-4 mb-3"></i>
                    <h5 class="text-white text-uppercase" style="letter-spacing: 1px;">Proveedores</h5>
                    <h2 class="display-3 fw-bold text-white">{{ $totalSuppliers }}</h2>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-light btn-sm mt-2 rounded-pill text-success fw-bold px-3">Contactar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        
        <div class="col-md-8">
            @if($lowStock > 0)
                <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center" role="alert" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill fs-2 me-3"></i>
                    <div>
                        <h5 class="alert-heading fw-bold mb-1">¡Alerta de Inventario!</h5>
                        <p class="mb-0">Tienes <strong>{{ $lowStock }} prendas</strong> con menos de 5 unidades. ¡Es hora de reponer!</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-danger ms-auto rounded-pill px-4">Revisar</a>
                </div>
            @else
             
                <div class="alert shadow-sm border-0 d-flex align-items-center" role="alert" style="background-color: #d1e7dd; border-left: 6px solid #198754; border-radius: 12px;">
                    <i class="bi bi-check-circle-fill fs-2 me-3" style="color: #0f5132;"></i>
                    <div>
                        <h5 class="alert-heading fw-bold mb-1" style="color: #17241e;">Todo bajo control</h5>
                        <p class="mb-0" style="color: #145c36;">El inventario está saludable. ¡Buenas ventas!</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header bg-white fw-bold text-secondary border-0 pt-3">Acciones Rápidas</div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('products.create') }}" class="btn btn-outline-danger text-start rounded-pill">
                            <i class="bi bi-plus-lg me-2"></i>Nueva Prenda
                        </a>
                        <a href="{{ route('movements.create') }}" class="btn btn-outline-dark text-start rounded-pill">
                            <i class="bi bi-arrow-left-right me-2"></i>Registrar Venta/Compra
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection