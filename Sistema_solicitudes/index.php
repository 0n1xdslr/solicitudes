<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Si existe la sesión del usuario, lo redirigimos a su panel correspondiente
if (isset($_SESSION['usuario_id']) && isset($_SESSION['usuario_rol'])) {
    if ($_SESSION['usuario_rol'] == 1) {
        header("Location: views/admin.php");
    } else {
        header("Location: views/empleado.php");
    }
    exit;
} else {
    // Si no está logueado, va directo al formulario de ingreso
    header("Location: views/login.php");
    exit;
}
?>