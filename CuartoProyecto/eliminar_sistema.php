<?php
require_once 'config.php';

// Verificar que es admin
requiereAdmin();

// Validar ID
$id = validarId($_GET['id'] ?? null);

if (!$id) {
    header("Location: lista_admin.php");
    exit();
}

// No permitir eliminarse a sí mismo
if ($id == $_SESSION['user_id']) {
    header("Location: lista_admin.php");
    exit();
}

// Eliminar usuario del sistema
$stmt = $conn->prepare("DELETE FROM UsuariosSistema WHERE id = ?");
$stmt->bind_param("i", $id);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <?php if ($stmt->execute()): ?>
            <div class="message message-success">
                <h2>Usuario Eliminado</h2>
                <p>El usuario del sistema ha sido eliminado correctamente.</p>
            </div>
            <p class="text-center">Serás redirigido en 2 segundos...</p>
            <meta http-equiv="refresh" content="2; url=lista_admin.php">
        <?php else: ?>
            <div class="message message-error">
                <h2>Error al Eliminar</h2>
                <p>
                    <?php echo htmlspecialchars($stmt->error); ?>
                </p>
            </div>
            <div class="text-center mt-20">
                <a href="lista_admin.php" class="btn btn-primary">Volver</a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>
<?php
$stmt->close();
$conn->close();
?>