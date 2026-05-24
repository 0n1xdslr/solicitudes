<?php
// Iniciamos la sesión para comprobar si ya hay un mensaje de error guardado
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Solicitudes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center px-3">
    <div class="card login-card p-4 bg-white">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary">Sistema de Solicitudes</h3>
            <p class="text-muted small">Ingresa tus credenciales para acceder</p>
        </div>

        <?php if (isset($_SESSION['login_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                <?php 
                    echo $_SESSION['login_error']; 
                    unset($_SESSION['login_error']); // Limpiamos el error para que no se quede estancado
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="../auth/login_process.php" method="POST">
            <div class="mb-3">
                <label for="correo" class="form-label text-secondary small fw-semibold">Correo Electrónico</label>
                <input type="email" name="correo" id="correo" class="form-control" placeholder="ejemplo@correo.com" required>
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label text-secondary small fw-semibold">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold mb-3">Iniciar Sesión</button>
            
            <div class="position-relative my-4 text-center">
                <hr class="text-muted">
                <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 text-muted small">O</span>
            </div>

            <a href="../auth/google_callback.php" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center fw-semibold gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-google" viewBox="0 0 16 16">
                  <path d="M15.545 6.558a9.4 9.4 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0c2.244 0 4.133.82 5.613 2.22l-1.92 1.92C10.608 3.167 9.431 2.72 8 2.72a5.28 5.28 0 1 0 0 10.56c2.5 0 4.183-1.68 4.606-3.722H8V6.558z"/>
                </svg>
                Iniciar sesión con Google
            </a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>