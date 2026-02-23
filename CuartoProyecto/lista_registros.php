<?php
require_once 'config.php';

// Verificar que es admin
requiereAdmin();

// Obtener todos los registros de la tabla Usuarios
$sql = "SELECT * FROM Usuarios ORDER BY fecha_registro DESC";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros de Usuarios</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container container-wide">
        <div class="header">
            <h2>Registros de Usuarios</h2>
            <div class="user-info">
                <span class="user-badge badge-admin">Admin:
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="btn btn-secondary btn-sm">Cerrar Sesión</a>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <a href="lista_admin.php" class="btn btn-primary">← Volver a Usuarios del Sistema</a>
            <a href="index.html" class="btn btn-success" style="margin-left: 10px;">+ Nuevo Registro</a>
        </div>

        <?php if ($resultado->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Newsletter</th>
                        <th>Género</th>
                        <th>País</th>
                        <th>Fecha Nac.</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php echo $fila['id']; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($fila['nombre']); ?>
                            </td>
                            <td>
                                <?php echo $fila['newsletter'] ? '✓ Sí' : '✗ No'; ?>
                            </td>
                            <td>
                                <?php echo ucfirst(htmlspecialchars($fila['genero'])); ?>
                            </td>
                            <td>
                                <?php echo ucfirst(htmlspecialchars($fila['pais'])); ?>
                            </td>
                            <td>
                                <?php echo date('d/m/Y', strtotime($fila['fecha_nacimiento'])); ?>
                            </td>
                            <td class="actions">
                                <a href="agregar_sistema.php?nombre=<?php echo urlencode($fila['nombre']); ?>&rol=admin"
                                    class="btn btn-primary btn-sm"
                                    onclick="return confirm('¿Hacer a <?php echo htmlspecialchars($fila['nombre']); ?> Admin del sistema?');">
                                    Hacer Admin
                                </a>
                                <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn btn-success btn-sm">Editar</a>
                                <a href="eliminar.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar este registro?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="message">
                <p>No hay registros de usuarios.</p>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>
<?php
$conn->close();
?>