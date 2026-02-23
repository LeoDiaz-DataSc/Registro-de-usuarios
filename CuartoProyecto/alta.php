<?php
require_once 'config.php';

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit();
}

// Recibir y sanitizar datos
$nombre = sanitizar($_POST['nombre']);
$newsletter = isset($_POST['newsletter']) ? 1 : 0;
$genero = sanitizar($_POST['genero']);
$pais = sanitizar($_POST['pais']);
$fecha_nacimiento = sanitizar($_POST['fecha_nacimiento']);

// Validaciones del servidor
$errores = [];

// Validar nombre
if (strlen($nombre) < 2) {
    $errores[] = "El nombre completo es requerido.";
}

// Validar género
if (!in_array($genero, ['masculino', 'femenino', 'otro'])) {
    $errores[] = "Género no válido.";
}

// Validar país
if (!in_array($pais, ['mexico', 'espana', 'argentina', 'colombia'])) {
    $errores[] = "País no válido.";
}

// Validar fecha de nacimiento
if (empty($fecha_nacimiento) || !strtotime($fecha_nacimiento)) {
    $errores[] = "Fecha de nacimiento no válida.";
}

// Si hay errores, mostrarlos
if (!empty($errores)) {
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error de Registro</title>
        <link rel="stylesheet" href="styles.css">
    </head>

    <body>
        <div class="container">
            <div class="message message-error">
                <h2>Error en el Registro</h2>
                <ul style="text-align: left; margin-top: 10px;">
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="text-center mt-20">
                <a href="index.html" class="btn btn-primary">Volver al formulario</a>
            </div>
        </div>
    </body>

    </html>
    <?php
    $conn->close();
    exit();
}

// Insertar en tabla Usuarios
$stmt = $conn->prepare("INSERT INTO Usuarios (nombre, newsletter, genero, pais, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sisss", $nombre, $newsletter, $genero, $pais, $fecha_nacimiento);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <?php if ($stmt->execute()): ?>
            <div class="message message-success">
                <h2>¡Registro Exitoso!</h2>
                <p>El usuario <strong><?php echo htmlspecialchars($nombre); ?></strong> ha sido registrado correctamente.
                </p>
            </div>
            <p class="text-center">Serás redirigido al login en 3 segundos...</p>
            <meta http-equiv="refresh" content="3; url=login.html">
        <?php else: ?>
            <div class="message message-error">
                <h2>Error en el Registro</h2>
                <p><?php echo htmlspecialchars($stmt->error); ?></p>
            </div>
            <div class="text-center mt-20">
                <a href="index.html" class="btn btn-primary">Volver al formulario</a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>
<?php
$stmt->close();
$conn->close();
?>