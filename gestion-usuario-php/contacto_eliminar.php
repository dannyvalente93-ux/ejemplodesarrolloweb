<?php
session_start();
require 'config.php';

// Verificar si el usuario inició sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: panel.php");
    exit;
}

$id = (int) $_GET['id'];
$usuario_id = (int) $_SESSION['usuario_id'];
$es_admin = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin');

try {
    if ($es_admin) {
        // El admin puede eliminar cualquier contacto
        $stmt = $conexion->prepare("DELETE FROM contactos WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } else {
        // Los usuarios normales solo pueden eliminar sus propios contactos
        $stmt = $conexion->prepare("DELETE FROM contactos WHERE id = :id AND usuario_id = :usuario_id");
        $stmt->execute([
            ':id'         => $id,
            ':usuario_id' => $usuario_id
        ]);
    }
} catch (PDOException $e) {
    // Error silencioso en producción
}

header("Location: panel.php?mensaje=eliminado");
exit;
?>