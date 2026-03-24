<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Naty's Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fff0f5 0%, #fad0c4 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(214, 51, 132, 0.15);
        }
        .btn-login {
            background-color: #d63384;
            color: white;
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: bold;
            border: none;
        }
        .btn-login:hover {
            background-color: #9f1c57;
            color: white;
        }
        .form-control:focus {
            border-color: #ffb6c1;
            box-shadow: 0 0 0 0.25rem rgba(255, 182, 193, 0.25);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-login p-4 bg-white">
                    <div class="text-center mb-4">
                        <h2 style="color: #d63384; font-family: 'Georgia', serif;">✨ Acceso VIP</h2>
                        <p class="text-muted small">Solo personal autorizado</p>
                    </div>

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="usuario@boutique.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold">Contraseña</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                        </div>

                        @error('email')
                            <div class="alert alert-danger py-2 small">{{ $message }}</div>
                        @enderror

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-login">
                                Entrar al Sistema
                            </button>
                        </div>
                    </form>
                </div>
                <div class="text-center mt-3 text-muted small">
                    Naty's Boutique System v1.0
                </div>
            </div>
        </div>
    </div>

</body>
</html>