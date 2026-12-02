<?php
session_start();

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';

// Verificar si el usuario actual es administrador
$es_admin = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin');

// Obtener parámetros de búsqueda, orden y favoritos
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'id';
$direccion = (isset($_GET['direccion']) && strtoupper($_GET['direccion']) === 'ASC') ? 'ASC' : 'DESC';
$solo_favoritos = isset($_GET['solo_favoritos']) && $_GET['solo_favoritos'] == '1';

// Validar columnas permitidas para ordenar
$columnas_permitidas = ['id', 'nombre', 'ciudad', 'fecha_creacion'];
if (!in_array($orden, $columnas_permitidas)) {
    $orden = 'id';
}

// Construir consulta con LEFT JOIN a categorias y usuarios
$sql = "SELECT c.*, cat.nombre AS categoria_nombre, u.nombre AS dueno_nombre 
        FROM contactos c 
        LEFT JOIN categorias cat ON c.categoria_id = cat.id 
        LEFT JOIN usuarios u ON c.usuario_id = u.id 
        WHERE 1=1";

$params = [];

// Si NO es admin, mostrar únicamente sus propios contactos
if (!$es_admin) {
    $sql .= " AND c.usuario_id = :usuario_id";
    $params[':usuario_id'] = $_SESSION['usuario_id'];
}

if ($solo_favoritos) {
    $sql .= " AND c.favorito = 1";
}

if ($buscar !== '') {
    $sql .= " AND (c.nombre LIKE :buscar1 OR c.correo LIKE :buscar2 OR c.ciudad LIKE :buscar3 OR c.telefono LIKE :buscar4)";
    $termino = "%$buscar%";
    $params[':buscar1'] = $termino;
    $params[':buscar2'] = $termino;
    $params[':buscar3'] = $termino;
    $params[':buscar4'] = $termino;
}

$sql .= " ORDER BY c.$orden $direccion";

try {
    $stmt = $conexion->prepare($sql);
    $stmt->execute($params);
    $contactos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error al cargar los contactos.";
    $contactos = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Contactos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1150px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; }
        .badge-admin { background: #ff9800; color: white; font-size: 12px; padding: 3px 8px; border-radius: 12px; vertical-align: middle; margin-left: 8px; }
        .btn { padding: 8px 14px; border-radius: 4px; text-decoration: none; display: inline-block; margin: 2px; border: none; cursor: pointer; font-size: 14px; }
        .btn-green { background: #4CAF50; color: white; }
        .btn-red { background: #f44336; color: white; }
        .btn-blue { background: #2196F3; color: white; }
        .alerta { background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 4px; border: 1px solid #c8e6c9; margin: 15px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f5f5f5; }
        th a { text-decoration: none; color: #333; }
    </style>
</head>
<body>
    <div class="header">
        <h2>
            📒 Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario'); ?>
            <?php if ($es_admin): ?><span class="badge-admin">👑 Admin</span><?php endif; ?>
        </h2>
        <div>
            <a href="contacto_registrar.php" class="btn btn-green">➕ Nuevo Contacto</a>
            <a href="logout.php" class="btn btn-red">🚪 Cerrar Sesión</a>
        </div>
    </div>

    <!-- ALERTAS DE CONFIRMACIÓN -->
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alerta">
            <?php
            if ($_GET['mensaje'] === 'registrado') echo "✅ Contacto guardado correctamente.";
            elseif ($_GET['mensaje'] === 'actualizado') echo "✅ Contacto actualizado correctamente.";
            elseif ($_GET['mensaje'] === 'eliminado') echo "🗑️ Contacto eliminado correctamente.";
            ?>
        </div>
    <?php endif; ?>

    <p>
        <a href="panel.php?solo_favoritos=1">⭐ Ver solo favoritos</a> | 
        <a href="panel.php">📋 Ver todos</a>
    </p>

    <!-- FORMULARIO DE BÚSQUEDA -->
    <form method="GET" action="panel.php" style="margin: 15px 0;">
        <input type="text" name="buscar" placeholder="Buscar por nombre, teléfono, correo o ciudad..." 
               value="<?php echo htmlspecialchars($buscar); ?>" style="padding: 7px; width: 320px;">
        <button type="submit" class="btn btn-blue">🔍 Buscar</button>
        <?php if ($buscar !== '' || $solo_favoritos): ?>
            <a href="panel.php" class="btn">❌ Limpiar filtros</a>
        <?php endif; ?>
    </form>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- TABLA DE CONTACTOS -->
    <table>
        <thead>
            <tr>
                <th>
                    <a href="panel.php?orden=nombre&direccion=<?php echo $direccion === 'ASC' ? 'DESC' : 'ASC'; ?>&buscar=<?php echo urlencode($buscar); ?><?php echo $solo_favoritos ? '&solo_favoritos=1' : ''; ?>">
                        Nombre <?php echo $orden === 'nombre' ? ($direccion === 'ASC' ? '↑' : '↓') : ''; ?>
                    </a>
                </th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>
                    <a href="panel.php?orden=ciudad&direccion=<?php echo $direccion === 'ASC' ? 'DESC' : 'ASC'; ?>&buscar=<?php echo urlencode($buscar); ?><?php echo $solo_favoritos ? '&solo_favoritos=1' : ''; ?>">
                        Ciudad <?php echo $orden === 'ciudad' ? ($direccion === 'ASC' ? '↑' : '↓') : ''; ?>
                    </a>
                </th>
                <th>Categoría</th>
                <?php if ($es_admin): ?>
                    <th>Propietario</th>
                <?php endif; ?>
                <th>
                    <a href="panel.php?orden=fecha_creacion&direccion=<?php echo $direccion === 'ASC' ? 'DESC' : 'ASC'; ?>&buscar=<?php echo urlencode($buscar); ?><?php echo $solo_favoritos ? '&solo_favoritos=1' : ''; ?>">
                        Fecha <?php echo $orden === 'fecha_creacion' ? ($direccion === 'ASC' ? '↑' : '↓') : ''; ?>
                    </a>
                </th>
                <th style="text-align: center;">Favorito</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($contactos) > 0): ?>
                <?php foreach ($contactos as $c): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($c['telefono'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($c['correo']); ?></td>
                        <td><?php echo htmlspecialchars($c['ciudad'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($c['categoria_nombre'] ?? 'Sin categoría'); ?></td>
                        <?php if ($es_admin): ?>
                            <td><?php echo htmlspecialchars($c['dueno_nombre'] ?? 'Desconocido'); ?></td>
                        <?php endif; ?>
                        <td><?php echo date('d/m/Y H:i', strtotime($c['fecha_creacion'])); ?></td>
                        <td style="text-align: center;">
                            <?php if (!empty($c['favorito'])): ?>
                                ⭐ <a href="toggle_favorito.php?id=<?php echo $c['id']; ?>">Quitar</a>
                            <?php else: ?>
                                ☆ <a href="toggle_favorito.php?id=<?php echo $c['id']; ?>">Marcar</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="contacto_editar.php?id=<?php echo $c['id']; ?>" class="btn btn-blue">✏️ Editar</a>
                            <a href="contacto_eliminar.php?id=<?php echo $c['id']; ?>" class="btn btn-red" onclick="return confirm('¿Eliminar este contacto?')">🗑️ Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?php echo $es_admin ? '9' : '8'; ?>" style="text-align: center; padding: 20px;">No se encontraron contactos.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>