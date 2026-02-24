<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acceso Clínico | Sistema de Historias Clínicas</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4b6cb7;
            --secondary-color: #182848;
            --accent-color: #5b86e5;
            --text-color: #2c3e50;
            --light-color: #ffffff;
            --soft-gray: #f8f9fa;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--soft-gray);
            color: var(--text-color);
            height: 100vh;
            overflow: hidden;
            margin: 0;
        }
        
        .login-wrapper {
            display: flex;
            height: 100%;
        }
        
        .login-illustration {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .login-illustration::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            top: -100px;
            right: -100px;
        }
        
        .login-illustration::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            bottom: -50px;
            left: -50px;
        }
        
        .illustration-content {
            max-width: 400px;
            text-align: center;
            color: white;
            padding: 2rem;
        }
        
        .illustration-content img {
            width: 90%;
            margin-bottom: 2rem;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
        }
        .illustration-content h2 {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 2rem;
        }
        
        .illustration-content p {
            opacity: 0.9;
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
        }
        
        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: var(--light-color);
        }
        
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            background-color: var(--light-color);
            transition: var(--transition);
            padding: 2.5rem;
        }
        
        .brand-logo {
            width: 300px;
            height: 90px;
            margin: 0 auto 1.5rem;
            display: block;
            object-fit: contain;
            transition: var(--transition);
        }

        
        
        .brand-logo:hover {
            transform: scale(1.05) rotate(-3deg);
        }
        
        .card-title {
            font-weight: 600;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 1.75rem;
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .card-title::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            margin: 0.5rem auto 0;
            border-radius: 3px;
        }
        
        .form-control {
            height: 50px;
            border-radius: var(--border-radius);
            border: 1px solid #e9ecef;
            padding-left: 50px;
            transition: var(--transition);
            font-family: 'Open Sans', sans-serif;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(75, 108, 183, 0.2);
        }
        
        .input-group-text {
            background-color: transparent;
            border-right: none;
            position: absolute;
            z-index: 10;
            top: 50%;
            transform: translateY(-50%);
            left: 15px;
            color: var(--primary-color);
            font-size: 1.1rem;
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            height: 50px;
            border-radius: var(--border-radius);
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: var(--transition);
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(75, 108, 183, 0.3);
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--primary-color);
            z-index: 10;
            font-size: 1.1rem;
        }
        
        .alert {
            border-radius: var(--border-radius);
            border-left: 4px solid;
        }
        
        .footer-text {
            text-align: center;
            margin-top: 2rem;
            color: #6c757d;
            font-size: 0.85rem;
            font-family: 'Open Sans', sans-serif;
        }
        
        .health-icon {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-right: 8px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .login-illustration {
                display: none;
            }
            
            .login-container {
                width: 100%;
                max-width: 500px;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 576px) {
            .login-card {
                padding: 1.5rem;
            }
            
            .brand-logo {
                width: 200px;
                height: 80px;
            }
            
            .card-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-illustration">
            <div class="illustration-content">
                <img src="dist/img/1.png" alt="Ilustración Salud Mental">
                <h2>Sistema de Historias Clínicas</h2>
                <p>Plataforma segura para la gestión de pacientes en el área de psiquiatría y psicología. Acceso exclusivo para profesionales autorizados.</p>
            </div>
        </div>
        
        <div class="login-container">
            <div class="login-card" style="animation: fadeIn 0.6s ease-in-out;">
                <div class="text-center mb-4">
                    <img src="dist/img/logo.png" alt="Logo Salud Mental" class="brand-logo">
                </div>
                
                <h2 class="card-title">Iniciar Sesión</h2>
                <p class="text-center text-muted mb-4">Ingrese sus credenciales
                <!-- Mensajes de estado -->
                @if(session('logout'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle health-icon"></i>
                        <strong>Sesión cerrada</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle health-icon"></i>
                        <strong>Error:</strong> {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if ($errors->has('session_expired'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-clock health-icon"></i>
                        <strong>Advertencia:</strong> {{ $errors->first('session_expired') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                    @csrf
                    
                    <div class="mb-3 position-relative">
                        <label for="name" class="form-label fw-medium mb-2">
                            <i class="fas fa-user-md me-2"></i>Usuario
                        </label>
                        <div class="position-relative">
                            <i class="fas fa-user-tie input-group-text"></i>
                            <input type="text" name="name" id="name" class="form-control ps-5" 
                                   placeholder="Ingrese su usuario" value="{{ old('name') }}" required autofocus>
                        </div>
                        <div class="invalid-feedback">
                            Por favor ingrese su nombre de usuario
                        </div>
                    </div>
                    
                    <div class="mb-4 position-relative">
                        <label for="password" class="form-label fw-medium mb-2">
                            <i class="fas fa-key me-2"></i>Contraseña
                        </label>
                        <div class="position-relative">
                            <i class="fas fa-lock input-group-text"></i>
                            <input type="password" name="password" id="password" class="form-control ps-5" 
                                   placeholder="Ingrese su contraseña" required>
                            <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                        </div>
                        <div class="invalid-feedback">
                            Por favor ingrese su contraseña
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-login btn-primary text-white">
                            <i class="fas fa-sign-in-alt me-2"></i> Acceder al Sistema
                        </button>
                    </div>
                </form>

                
                <div class="footer-text mt-4">
                    <p class="small">© {{ date('Y') }} Sistema de Historias Clínicas<br>Psiquiatría y Psicología</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Mostrar/ocultar contraseña
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
        
        // Validación de formulario
        (function() {
            'use strict';
            
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation');
            
            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        
                        form.classList.add('was-validated');
                    }, false);
                });
        })();
        
        // Efecto de carga al enviar el formulario
        $('form').submit(function() {
            const btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Validando...');
        });
        
        // Cerrar sesión al recargar la página
        window.onbeforeunload = function() {
            $.ajax({
                url: '{{ route('logout') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                async: false
            });
        };
    </script>
</body>
</html>