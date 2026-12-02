<?php
session_start();

require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $contraseña = isset($_POST['contraseña']) ? $_POST['contraseña'] : '';

    if (!empty($correo) && !empty($contraseña)) {
        try {
            $stmt = $conexion->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE correo = :correo LIMIT 1");
            $stmt->bindParam(':correo', $correo);
            $stmt->execute();
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($contraseña, $usuario['password'])) {
                session_regenerate_id(true); // Refuerza la seguridad de la sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol'] = !empty($usuario['rol']) ? $usuario['rol'] : 'usuario';
                header("Location: panel.php");
                exit;
            } else {
                header("Location: login.php?error=credenciales");
                exit;
            }
        } catch (PDOException $e) {
            header("Location: login.php?error=servidor");
            exit;
        }
    } else {
        header("Location: login.php?error=campos");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>