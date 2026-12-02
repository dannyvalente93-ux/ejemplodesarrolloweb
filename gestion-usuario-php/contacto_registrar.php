<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';

$error = "";

// Obtener las categorías disponibles de la base de datos
try {
    $stmt_cat = $conexion->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
    $categorias = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categorias = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $ciudad = isset($_POST['ciudad']) ? trim($_POST['ciudad']) : '';
    $categoria_id = !empty($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : null;
    $favorito = isset($_POST['favorito']) ? 1 : 0;
    $id_usuario = $_SESSION['usuario_id'];

    if (empty($nombre) || empty($correo)) {
        $error = "⚠️ El nombre y el correo son obligatorios.";
    } else {
        try {
            $stmt = $conexion->prepare("INSERT INTO contactos (usuario_id, nombre, telefono, correo, ciudad, categoria_id, favorito) 
                                        VALUES (:usuario_id, :nombre, :telefono, :correo, :ciudad, :categoria_id, :favorito)");
            
            $stmt->bindParam(':usuario_id', $id_usuario);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':ciudad', $ciudad);
            $stmt->bindValue(':categoria_id', $categoria_id, $categoria_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $stmt->bindParam(':favorito', $favorito, PDO::PARAM_INT);

            if ($stmt->execute()) {
                header("Location: panel.php?mensaje=registrado");
                exit;
            }
        } catch (PDOException $e) {
            $error = "❌ Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Contacto</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; padding: 20px; }
        h2 { text-align: center; }
        input[type="text"], input[type="email"], select { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .checkbox-group { margin: 12px 0; display: flex; align-items: center; gap: 8px; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; width: 100%; }
        .error { color: red; background: #ffebee; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        a { color: #2196F3; text-decoration: none; }
    </style>
</head>
<body>
    <h2>➕ Agregar Nuevo Contacto</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="contacto_registrar.php">
        Nombre completo:
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre ?? ''); ?>" required>

        Teléfono:
        <input type="text" name="telefono" value="<?php echo htmlspecialchars($telefono ?? ''); ?>">

        Correo electrónico:
        <input type="email" name="correo" value="<?php echo htmlspecialchars($correo ?? ''); ?>" required>

        Ciudad:
        <input type="text" name="ciudad" value="<?php echo htmlspecialchars($ciudad ?? ''); ?>">

        Categoría:
        <select name="categoria_id">
            <option value="">-- Sin categoría --</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($categoria_id) && $categoria_id == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['nombre']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="checkbox-group">
            <input type="checkbox" id="favorito" name="favorito" value="1" <?php echo !empty($favorito) ? 'checked' : ''; ?>>
            <label for="favorito">⭐ Marcar como favorito</label>
        </div>

        <button type="submit">Guardar Contacto</button>
    </form>

    <p><a href="panel.php">← Volver al panel</a></p>
</body>
</html>