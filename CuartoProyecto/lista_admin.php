<?php
require_once 'config.php';

// Verificar que es admin
requiereAdmin();

// Obtener todos los usuarios del sistema (excepto el actual)
$usuario_actual_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM UsuariosSistema WHERE id != ? ORDER BY fecha_creacion DESC");
$stmt->bind_param("i", $usuario_actual_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Usuarios del Sistema</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container container-wide">
        <div class="header">
            <h2>Usuarios del Sistema</h2>
            <div class="user-info">
                <span class="user-badge badge-admin">Admin:
                    <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn btn-secondary btn-sm">Cerrar Sesión</a>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <a href="index.html" class="btn btn-success">+ Registrar Nuevo Usuario</a>
            <a href="lista_registros.php" class="btn btn-primary" style="margin-left: 10px;">Ver Registros</a>
        </div>

        <?php if ($resultado->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $fila['id']; ?></td>
                            <td><?php echo htmlspecialchars($fila['username']); ?></td>
                            <td>
                                <span
                                    class="user-badge <?php echo ($fila['rol'] === 'admin') ? 'badge-admin' : 'badge-vista'; ?>">
                                    <?php echo ucfirst($fila['rol']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($fila['fecha_creacion'])); ?></td>
                            <td class="actions">
                                <?php if ($fila['rol'] === 'vista'): ?>
                                    <a href="cambiar_rol.php?id=<?php echo $fila['id']; ?>&accion=promover"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('¿Promover a <?php echo htmlspecialchars($fila['username']); ?> a Admin?');">
                                        Promover a Admin
                                    </a>
                                <?php else: ?>
                                    <a href="cambiar_rol.php?id=<?php echo $fila['id']; ?>&accion=degradar"
                                        class="btn btn-secondary btn-sm"
                                        onclick="return confirm('¿Degradar a <?php echo htmlspecialchars($fila['username']); ?> a Vista?');">
                                        Degradar a Vista
                                    </a>
                                <?php endif; ?>
                                <a href="eliminar_sistema.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar usuario <?php echo htmlspecialchars($fila['username']); ?>?');">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="message">
                <p>No hay otros usuarios en el sistema.</p>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>
<?php
$stmt->close();
$conn->close();
?>