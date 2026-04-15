<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión — AdminPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    @if (!app()->environment('testing'))
        @vite(['resources/css/login.css'])
    @endif
</head>
<body class="login-page">
    <div class="login-bg" aria-hidden="true"></div>
    <div class="login-wrap">
        <div class="login-brand d-none d-lg-flex">
            <div class="login-brand-inner">
                <span class="login-brand-badge"><i class="fas fa-shield-halved me-2"></i>Acceso seguro</span>
                <h1 class="login-brand-title">AdminPro</h1>
                <p class="login-brand-text">Gestiona tu catálogo de productos con una interfaz clara y rápida.</p>
            </div>
        </div>
        <div class="login-panel">
            <div class="card login-card border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="login-logo-wrap mb-3">
                            <i class="fas fa-store login-logo"></i>
                        </div>
                        <h2 class="login-title mb-1">Bienvenido</h2>
                        <p class="login-subtitle mb-0">Ingresa con tu usuario y contraseña</p>
                    </div>

                    <div id="error-msg" class="alert alert-danger border-0 shadow-sm d-none mb-4" role="alert"></div>

                    <form id="loginForm" novalidate>
                        <div class="mb-3">
                            <label for="usuario" class="form-label login-label">Usuario</label>
                            <div class="input-group input-group-lg login-input-group">
                                <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" id="usuario" class="form-control" placeholder="Tu usuario" autocomplete="username" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label login-label">Contraseña</label>
                            <div class="input-group input-group-lg login-input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" id="password" class="form-control" placeholder="••••••••" autocomplete="current-password" required>
                                <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword" title="Mostrar u ocultar" aria-label="Mostrar contraseña">
                                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-login py-3" id="btnLogin">
                            <span class="btn-login-label"><i class="fas fa-arrow-right-to-bracket me-2"></i>Entrar</span>
                            <span class="btn-login-spinner d-none"><span class="spinner-border spinner-border-sm me-2" role="status"></span>Entrando…</span>
                        </button>
                    </form>
                </div>
            </div>
            <p class="login-footer text-center mt-4 mb-0 small">© {{ now()->year }} AdminPro</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if (!app()->environment('testing'))
        @vite(['resources/js/login.js'])
    @endif
</body>
</html>
