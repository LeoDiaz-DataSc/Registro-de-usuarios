<?php
require_once 'config.php';

// Verificar que es admin
requiereAdmin();

// Validar parámetros
$nombre = sanitizar($_GET['nombre'] ?? '');
$rol = sanitizar($_GET['rol'] ?? 'vista');

if (empty($nombre)) {
    header("Location: lista_registros.php");
    exit();
}

// Validar rol
if (!in_array($rol, ['admin', 'vista'])) {
    $rol = 'vista';
}

// Verificar si el usuario ya existe en UsuariosSistema
$stmt = $conn->prepare("SELECT id FROM UsuariosSistema WHERE username = ?");
$stmt->bind_param("s", $nombre);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    // Ya existe, actualizar rol
    $stmt2 = $conn->prepare("UPDATE UsuariosSistema SET rol = ? WHERE username = ?");
    $stmt2->bind_param("ss", $rol, $nombre);
    $stmt2->execute();
    $mensaje = "Rol actualizado a " . ucfirst($rol);
    $stmt2->close();
} else {
    // No existe, insertar nuevo usuario del sistema
    $stmt2 = $conn->prepare("INSERT INTO UsuariosSistema (username, rol) VALUES (?, ?)");
    $stmt2->bind_param("ss", $nombre, $rol);
    $stmt2->execute();
    $mensaje = "Usuario agregado al sistema como " . ucfirst($rol);
    $stmt2->close();
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar al Sistema</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <div class="message message-success">
            <h2>¡Éxito!</h2>
            <p>
                <?php echo htmlspecialchars($mensaje); ?>
            </p>
            <p><strong>
                    <?php echo htmlspecialchars($nombre); ?>
                </strong> ahora puede acceder al sistema.</p>
        </div>
        <p class="text-center">Serás redirigido en 2 segundos...</p>
        <meta http-equiv="refresh" content="2; url=lista_registros.php">
    </div>
</body>

</html>