<?php
$servidor   = "sql313.infinityfree.com";
$usuario    = "if0_43534964";
$contraseña = ""; 
$base_datos = "if0_43534964_ejemplosdesarrolloweb";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$base_datos;charset=utf8mb4",
        $usuario,
        $contraseña,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Mensaje genérico para no exponer detalles del servidor
    die("Error al conectar con la base de datos. Intenta más tarde.");
}
?>