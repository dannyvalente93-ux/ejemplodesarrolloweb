<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';

if (!isset($_GET['id'])) {
    header("Location: panel.php");
    exit;
}

$id = (int) $_GET['id'];
$usuario_id = (int) $_SESSION['usuario_id'];
$es_admin = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin');
$error = "";

// Obtener el contacto (si es admin, busca sin restricción de dueño)
if ($es_admin) {
    $stmt = $conexion->prepare("SELECT * FROM contactos WHERE id = :id");
    $stmt->execute([':id' => $id]);
} else {
    $stmt = $conexion->prepare("SELECT * FROM contactos WHERE id = :id AND usuario_id = :usuario_id");
    $stmt->execute([
        ':id'         => $id,
        ':usuario_id' => $usuario_id
    ]);
}
$contacto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contacto) {
    header("Location: panel.php");
    exit;
}

// Obtener categorías disponibles
$stmt_cat = $conexion->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
$categorias = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $categoria_id = !empty($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : null;
    $favorito = (isset($_POST['favorito']) && $_POST['favorito'] == '1') ? 1 : 0;

    if (empty($nombre) || empty($correo)) {
        $error = "⚠️ El nombre y el correo son obligatorios.";
    } else {
        try {
            if ($es_admin) {
                $stmt = $conexion->prepare("UPDATE contactos 
                                            SET nombre = :nombre, telefono = :telefono, correo = :correo, 
                                                ciudad = :ciudad, categoria_id = :categoria_id, favorito = :favorito 
                                            WHERE id = :id");
            } else {
                $stmt = $conexion->prepare("UPDATE contactos 
                                            SET nombre = :nombre, telefono = :telefono, correo = :correo, 
                                                ciudad = :ciudad, categoria_id = :categoria_id, favorito = :favorito 
                                            WHERE id = :id AND usuario_id = :usuario_id");
                $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            }
            
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':ciudad', $ciudad);
            $stmt->bindValue(':categoria_id', $categoria_id, $categoria_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $stmt->bindParam(':favorito', $favorito, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                header("Location: panel.php?mensaje=actualizado");
                exit;
            }
        } catch (PDOException $e) {
            $error = "❌ Error al actualizar el contacto.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Contacto</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; }
        h2 { text-align: center; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; width: 100%; margin-top: 10px; }
        .error { color: red; background: #ffebee; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        a { color: #2196F3; text-decoration: none; }
    </style>
</head>
<body>
    <h2>✏️ Editar Contacto</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        Nombre completo:
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($contacto['nombre']); ?>" required>

        Teléfono:
        <input type="text" name="telefono" value="<?php echo htmlspecialchars($contacto['telefono'] ?? ''); ?>">

        Correo electrónico:
        <input type="email" name="correo" value="<?php echo htmlspecialchars($contacto['correo']); ?>" required>

        Ciudad:
        <input type="text" name="ciudad" value="<?php echo htmlspecialchars($contacto['ciudad'] ?? ''); ?>">

        Categoría:
        <select name="categoria_id">
            <option value="">-- Sin categoría --</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" 
                    <?php echo ($contacto['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['nombre']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        ¿Favorito?
        <select name="favorito">
            <option value="0" <?php echo ($contacto['favorito'] == 0) ? 'selected' : ''; ?>>No</option>
            <option value="1" <?php echo ($contacto['favorito'] == 1) ? 'selected' : ''; ?>>Sí ⭐</option>
        </select>

        <button type="submit">Guardar Cambios</button>
    </form>

    <p><a href="panel.php">← Volver al panel</a></p>
</body>
</html>