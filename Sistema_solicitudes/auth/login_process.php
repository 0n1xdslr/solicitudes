<?php
// 1. Iniciamos la sesión nativa de PHP
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Requerimos la conexión a la base de datos
require_once '../config/database.php';

// 3. Validamos que los datos hayan llegado por el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizamos el correo para evitar caracteres extraños
    $correo = filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password']);

    if (empty($correo) || empty($password)) {
        $_SESSION['login_error'] = "Por favor, completa todos los campos.";
        header("Location: ../views/login.php");
        exit;
    }

    try {
        // 4. Buscamos al usuario en la base de datos usando un Prepared Statement (Seguridad contra SQL Injection)
        $stmt = $pdo->prepare("SELECT id, nombre, correo, password, rol_id, session_id FROM usuarios WHERE correo = :correo");
        $stmt->execute(['correo' => $correo]);
        $usuario = $stmt->fetch();

        // 5. Verificamos si el usuario existe y si la contraseña coincide con el Hash almacenado
        if ($usuario && password_verify($password, $usuario['password'])) {
            
            // --- INICIO DEL CONTROL DE SESIÓN ÚNICA POR NAVEGADOR ---
            $current_session_id = session_id(); // Captura el ID de sesión del navegador actual

            // Si el campo session_id en la BD NO está vacío y es DIFERENTE al actual
            if (!empty($usuario['session_id']) && $usuario['session_id'] !== $current_session_id) {
                
                // Examen: Bloquear el acceso y disparar la alerta solicitada
                $_SESSION['login_error'] = "¡Acceso denegado! Existe una sesión activa previa en otro navegador o dispositivo.";
                header("Location: ../views/login.php");
                exit; // Detiene la ejecución por completo
            }
            // --- FIN DEL CONTROL DE SESIÓN ÚNICA ---


            // 6. Si pasó el bloqueo de sesión única, procedemos a registrar la nueva sesión en la BD
            $update_stmt = $pdo->prepare("UPDATE usuarios SET session_id = :session_id WHERE id = :id");
            $update_stmt->execute([
                'session_id' => $current_session_id,
                'id'         => $usuario['id']
            ]);

            // 7. Guardamos los datos del usuario en la sesión de PHP para usarlos en los paneles
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol']    = $usuario['rol_id'];

            // 8. Redirección inteligente según el Rol
            if ($usuario['rol_id'] == 1) {
                // Rol 1 = Administrador
                header("Location: ../views/admin.php");
            } else {
                // Rol 2 = Empleado
                header("Location: ../views/empleado.php");
            }
            exit;

        } else {
            // Error genérico por seguridad (No dar pistas de si falló el correo o la contraseña)
            $_SESSION['login_error'] = "Credenciales incorrectas. Inténtalo de nuevo.";
            header("Location: ../views/login.php");
            exit;
        }

    } catch (\PDOException $e) {
        $_SESSION['login_error'] = "Error en el servidor. Por favor intente más tarde.";
        header("Location: ../views/login.php");
        exit;
    }

} else {
    // Si intentan entrar a este archivo directamente por URL, los mandamos al login
    header("Location: ../views/login.php");
    exit;
}