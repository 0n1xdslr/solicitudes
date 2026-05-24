<?php
// Configuración de las credenciales de la base de datos
$host     = 'localhost';
$db       = 'sistema_solicitudes';
$user     = 'root'; // Cambia esto si tienes usuario en phpMyAdmin
$password = '';     // Cambia esto si tienes contraseña en phpMyAdmin
$charset  = 'utf8mb4';

// Opciones de configuración para PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Activa el manejo de errores/excepciones
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve los datos como array asociativo
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva la emulación para mayor seguridad real
];

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    // Creamos la instancia de conexión global
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (\PDOException $e) {
    // Si falla la conexión, detenemos el sistema y mostramos el error
    die("Error crítico de conexión a la base de datos: " . $e->getMessage());
}
?>