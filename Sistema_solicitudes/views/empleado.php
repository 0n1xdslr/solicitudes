<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- CONTROL DE ACCESO Y SEGURIDAD ---
// Si no hay sesión iniciada o el rol no es Empleado (Rol 2), se le expulsa al login
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 2) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';
$usuario_id = $_SESSION['usuario_id'];
$mensaje = "";
$clase_mensaje = "";

// --- PROCESAR EL REGISTRO DE UNA NUEVA SOLICITUD ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_solicitud'])) {
    $motivo = trim($_POST['motivo']);
    $fecha = $_POST['fecha_solicitud'];

    if (!empty($motivo) && !empty($fecha)) {
        try {
            // Inserción segura usando Prepared Statements contra SQL Injection
            $stmt = $pdo->prepare("INSERT INTO solicitudes (usuario_id, motivo, fecha_solicitud) VALUES (:usuario_id, :motivo, :fecha)");
            $stmt->execute([
                'usuario_id' => $usuario_id,
                'motivo'     => $motivo,
                'fecha'      => $fecha
            ]);
            $mensaje = "Solicitud registrada con éxito.";
            $clase_mensaje = "alert-success";
        } catch (\PDOException $e) {
            $mensaje = "Error al registrar la solicitud.";
            $clase_mensaje = "alert-danger";
        }
    } else {
        $mensaje = "Por favor, completa todos los campos.";
        $clase_mensaje = "alert-warning";
    }
}

// --- OBTENER EL HISTORIAL DE SOLICITUDES DEL EMPLEADO ---
try {
    $stmt = $pdo->prepare("SELECT id, motivo, fecha_solicitud, estado, fecha_creacion FROM solicitudes WHERE usuario_id = :usuario_id ORDER BY fecha_creacion DESC");
    $stmt->execute(['usuario_id' => $usuario_id]);
    $solicitudes = $stmt->fetchAll();
} catch (\PDOException $e) {
    $solicitudes = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Empleado - Sistema de Solicitudes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Panel Empleado</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <span class="navbar-text text-white me-3">
                Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
            </span>
            <a href="../auth/logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <?php if (!empty($mensaje)): ?>
        <div class="alert <?php echo $clase_mensaje; ?> alert-dismissible fade show" role="alert">
            <?php echo $mensaje; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-primary mb-3">Nueva Solicitud</h5>
                    <form action="empleado.php" method="POST">
                        <div class="mb-3">
                            <label for="fecha_solicitud" class="form-label small fw-semibold text-secondary">Fecha Requerida</label>
                            <input type="date" name="fecha_solicitud" id="fecha_solicitud" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="motivo" class="form-label small fw-semibold text-secondary">Motivo del Permiso</label>
                            <textarea name="motivo" id="motivo" rows="3" class="form-control" placeholder="Ej: Cita médica, motivos personales..." required></textarea>
                        </div>
                        <button type="submit" name="crear_solicitud" class="btn btn-primary w-100 fw-semibold">Enviar Solicitud</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-secondary mb-3">Mis Solicitudes de Permiso</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha Permiso</th>
                                    <th>Motivo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($solicitudes) > 0): ?>
                                    <?php foreach ($solicitudes as $sol): ?>
                                        <tr>
                                            <td class="text-nowrap"><?php echo date('d/m/Y', strtotime($sol['fecha_solicitud'])); ?></td>
                                            <td><?php echo htmlspecialchars($sol['motivo']); ?></td>
                                            <td>
                                                <?php if ($sol['estado'] === 'Pendiente'): ?>
                                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                                <?php elseif ($sol['estado'] === 'Aprobado'): ?>
                                                    <span class="badge bg-success">Aprobado</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Rechazado</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No has registrado ninguna solicitud aún.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>