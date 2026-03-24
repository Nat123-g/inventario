<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naty's Boutique System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        
        body { background-color: #f186c5; } 

        
        h1, h2, h3, h4 { color: #9f1c57; font-weight: 300; }

        /* BARRA DE NAVEGACIÓN */
        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 10px rgba(219, 112, 147, 0.2); 
            border-bottom: 3px solid #ffb6c1; 
        }
        .navbar-brand { 
            font-weight: bold; color: #d63384 !important; 
            font-family: 'Georgia', serif; 
        }
        .nav-link { color: #555 !important; font-weight: 500; }
        .nav-link:hover { color: #d63384 !important; }

        
        .btn-primary { 
            background-color: #ff69b4; border-color: #ff69b4; 
        }
        .btn-primary:hover { 
            background-color: #d1478c; border-color: #d1478c; 
        }
        .btn-warning { 
            background-color: #ffd700; color: #fff; border: none; 
        }
        
        /* TARJETAS FLOTANTES */
        .card { 
            border: none; border-radius: 15px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white mb-5">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-handbag-fill me-2"></i>Naty's Boutique
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav me-auto">
                    @auth 
                        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}"><i class="bi bi-tags me-1"></i>Categorías</a></li>
                        
                        @if(Auth::user()->role === 'duena')
                            <li class="nav-item"><a class="nav-link" href="{{ route('suppliers.index') }}"><i class="bi bi-truck me-1"></i>Proveedores</a></li>
                        @endif
                        
                        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}"><i class="bi bi-box2-heart me-1"></i>Ropa</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('movements.index') }}"><i class="bi bi-clock-history me-1"></i>Historial</a></li>
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item me-3">
                            <span class="navbar-text" style="color: #9f1c57; font-weight: bold;">
                                <i class="bi bi-person-circle me-1"></i> Hola, {{ Auth::user()->name }}
                            </span>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('¿Cerrar sesión?');">
                                    <i class="bi bi-box-arrow-right me-1"></i>Salir
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        
        @if(session('success'))
            <div class="alert alert-success shadow-sm border-0 mb-4" style="border-left: 5px solid #28a745 !important; background-color: #d4edda;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger shadow-sm border-0 mb-4" style="border-left: 5px solid #dc3545 !important; background-color: #f8d7da;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
        @endif

        @yield('content')
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>