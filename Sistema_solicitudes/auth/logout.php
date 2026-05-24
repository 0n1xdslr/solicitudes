<?php
// 1. Iniciamos la sesión para poder acceder a los datos del usuario actual
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Incluimos la conexión a la base de datos
require_once '../config/database.php';

// 3. Si hay un usuario con sesión activa, limpiamos su session_id en la base de datos
if (isset($_SESSION['usuario_id'])) {
    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET session_id = NULL WHERE id = :id");
        $stmt->execute(['id' => $_SESSION['usuario_id']]);
    } catch (\PDOException $e) {
        // Si falla la base de datos, dejamos que continúe el borrado local para no atrapar al usuario
    }
}

// 4. Destruimos todas las variables de sesión en PHP
$_SESSION = array();

// 5. Si se desea destruir la cookie de sesión por completo (Buena práctica de seguridad informática)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 6. Destruimos la sesión en el servidor
session_destroy();

// 7. Redirigimos al formulario de login con un mensaje de éxito opcional
session_start();
$_SESSION['login_error'] = "Sesión cerrada correctamente. El navegador ha sido liberado.";
header("Location: ../views/login.php");
exit;
?>