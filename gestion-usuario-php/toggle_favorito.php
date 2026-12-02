<<?php
session_start();
require 'config.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: panel.php");
    exit;
}

$id = (int) $_GET['id'];
$usuario_id = (int) $_SESSION['usuario_id'];
$es_admin = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin');
$volver = isset($_GET['volver']) ? $_GET['volver'] : 'panel.php';

// Obtener estado actual del contacto (si es admin, busca sin restricción de dueño)
if ($es_admin) {
    $stmt = $conexion->prepare("SELECT favorito FROM contactos WHERE id = :id");
    $stmt->execute([':id' => $id]);
} else {
    $stmt = $conexion->prepare("SELECT favorito FROM contactos WHERE id = :id AND usuario_id = :usuario_id");
    $stmt->execute([
        ':id'         => $id,
        ':usuario_id' => $usuario_id
    ]);
}

$contacto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($contacto) {
    // Alternar entre 1 y 0
    $nuevo_estado = ($contacto['favorito'] == 1) ? 0 : 1;

    // Actualizar en la base de datos
    if ($es_admin) {
        $stmt = $conexion->prepare("UPDATE contactos SET favorito = :favorito WHERE id = :id");
        $stmt->execute([
            ':favorito' => $nuevo_estado,
            ':id'       => $id
        ]);
    } else {
        $stmt = $conexion->prepare("UPDATE contactos SET favorito = :favorito WHERE id = :id AND usuario_id = :usuario_id");
        $stmt->execute([
            ':favorito'   => $nuevo_estado,
            ':id'         => $id,
            ':usuario_id' => $usuario_id
        ]);
    }
}

header("Location: $volver");
exit;
?>