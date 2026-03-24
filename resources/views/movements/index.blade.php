@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📖 Historial de Movimientos</h1>
        <div>
            <a href="{{ route('movements.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-arrow-left-right me-1"></i> Registrar Entrada/Salida
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary ms-2" style="border: 1px solid #ffb6c1; color: #d63384;">Volver</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #fff0f5;"> <tr>
                        <th class="ps-4" style="color: #9f1c57;">Fecha y Hora</th>
                        <th style="color: #9f1c57;">Prenda</th>
                        <th style="color: #9f1c57;">Tipo</th>
                        <th style="color: #9f1c57;">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($movements as $movement)
                        <tr style="background-color: {{ $movement->type == 'entrada' ? '#e8f5e9' : '#ffebee' }};">
                            
                            <td class="ps-4 text-secondary">
                                <i class="bi bi-clock me-2"></i>{{ $movement->created_at->format('d/m/Y h:i A') }}
                            </td>
                            
                            <td class="fw-bold text-dark">{{ $movement->product->name }}</td>
                            
                            <td>
                                @if($movement->type == 'entrada')
                                    <span class="badge bg-success" style="opacity: 0.8;">ENTRADA</span>
                                @else
                                    <span class="badge bg-danger" style="opacity: 0.8;">SALIDA</span>
                                @endif
                            </td>
                            
                            <td class="fw-bold fs-5 text-secondary">{{ $movement->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    @if($movements->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            Todavía no hay movimientos registrados.
        </div>
    @endif

@endsection