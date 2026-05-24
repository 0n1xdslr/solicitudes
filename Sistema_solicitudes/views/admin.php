<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- CONTROL DE ACCESO Y SEGURIDAD ---
// Si no hay sesión o el rol no es Administrador (Rol 1), se le expulsa al login
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 1) {
    header("Location: login.php");
    exit;
}

require_once '../config/database.php';
$mensaje = "";
$clase_mensaje = "";

// --- PROCESAR LA ACCIÓN DE APROBAR O RECHAZAR ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
    $solicitud_id = intval($_POST['solicitud_id']);
    $nuevo_estado = $_POST['nuevo_estado'];

    // Validamos que el estado sea uno de los permitidos
    if (in_array($nuevo_estado, ['Aprobado', 'Rechazado'])) {
        try {
            // Prepared Statement para actualizar el estado de forma segura
            $stmt = $pdo->prepare("UPDATE solicitudes SET estado = :estado WHERE id = :id");
            $stmt->execute([
                'estado' => $nuevo_estado,
                'id'     => $solicitud_id
            ]);
            $mensaje = "La solicitud #" . $solicitud_id . " fue " . strtolower($nuevo_estado) . " con éxito.";
            $clase_mensaje = "alert-success";
        } catch (\PDOException $e) {
            $mensaje = "Error al actualizar el estado de la solicitud.";
            $clase_mensaje = "alert-danger";
        }
    }
}

// --- OBTENER TODAS LA SOLICITUDES DE LA BASE DE DATOS ---
try {
    // Hacemos un INNER JOIN para traer también el nombre del empleado que hizo la solicitud
    $query = "SELECT s.id, s.motivo, s.fecha_solicitud, s.estado, s.fecha_creacion, u.nombre AS empleado 
              FROM solicitudes s 
              INNER JOIN usuarios u ON s.usuario_id = u.id 
              ORDER BY CASE WHEN s.estado = 'Pendiente' THEN 1 ELSE 2 END, s.fecha_creacion DESC";
    $stmt = $pdo->query($query);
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
    <title>Panel de Administración - Sistema de Solicitudes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Panel Administrador</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <span class="navbar-text text-white me-3">
                Admin: <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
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

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h4 class="card-title fw-bold text-secondary mb-4">Gestión de Solicitudes del Personal</h4>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th># ID</th>
                            <th>Empleado</th>
                            <th>Fecha Permiso</th>
                            <th>Motivo</th>
                            <th>Estado Actual</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($solicitudes) > 0): ?>
                            <?php foreach ($solicitudes as $sol): ?>
                                <tr>
                                    <td><strong><?php echo $sol['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($sol['empleado']); ?></td>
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
                                    <td class="text-center">
                                        <?php if ($sol['estado'] === 'Pendiente'): ?>
                                            <div class="d-flex justify-content-center gap-2">
                                                <form action="admin.php" method="POST">
                                                    <input type="hidden" name="solicitud_id" value="<?php echo $sol['id']; ?>">
                                                    <input type="hidden" name="nuevo_estado" value="Aprobado">
                                                    <button type="submit" name="cambiar_estado" class="btn btn-success btn-sm fw-semibold">Aprobar</button>
                                                </form>
                                                
                                                <form action="admin.php" method="POST">
                                                    <input type="hidden" name="solicitud_id" value="<?php echo $sol['id']; ?>">
                                                    <input type="hidden" name="nuevo_estado" value="Rechazado">
                                                    <button type="submit" name="cambiar_estado" class="btn btn-danger btn-sm fw-semibold">Rechazar</button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">Evaluada</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No hay ninguna solicitud registrada en el sistema.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>