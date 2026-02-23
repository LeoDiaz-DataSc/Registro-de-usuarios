<?php
require_once 'config.php';

// Verificar si está bloqueado por intentos fallidos
if (estaBloqueadoPorIntentos()) {
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acceso Bloqueado</title>
        <link rel="stylesheet" href="styles.css">
    </head>

    <body>
        <div class="container">
            <div class="message message-error">
                <h2>Acceso Temporalmente Bloqueado</h2>
                <p>Demasiados intentos fallidos. Por favor, espere 15 minutos.</p>
            </div>
            <div class="text-center mt-20">
                <a href="login.html" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </body>

    </html>
    <?php
    exit();
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.html");
    exit();
}

// Recibir y sanitizar datos
$nombre = sanitizar($_POST['nombre']);

// Validar que el nombre no esté vacío
if (empty($nombre)) {
    header("Location: login.html");
    exit();
}

// Buscar usuario en la tabla Usuarios por nombre
$stmt = $conn->prepare("SELECT id, nombre FROM Usuarios WHERE nombre = ?");
$stmt->bind_param("s", $nombre);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $user = $resultado->fetch_assoc();

    // Limpiar intentos fallidos
    limpiarIntentosLogin();

    // Iniciar sesión
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['nombre'];
    $_SESSION['rol'] = 'vista'; // Los usuarios registrados son rol vista por defecto

    // Redirigir a lista vista
    header("Location: lista_vista.php");
    exit();

} else {
    // Verificar si es un admin del sistema (tabla UsuariosSistema)
    $stmt2 = $conn->prepare("SELECT id, username, rol FROM UsuariosSistema WHERE username = ?");
    $stmt2->bind_param("s", $nombre);
    $stmt2->execute();
    $resultado2 = $stmt2->get_result();

    if ($resultado2->num_rows === 1) {
        $admin = $resultado2->fetch_assoc();

        // Limpiar intentos fallidos
        limpiarIntentosLogin();

        // Iniciar sesión
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['rol'] = $admin['rol'];

        // Redirigir según rol
        if ($admin['rol'] === 'admin') {
            header("Location: lista_admin.php");
        } else {
            header("Location: lista_vista.php");
        }
        exit();
    }
    $stmt2->close();

    // Usuario no encontrado
    registrarIntentoFallido($nombre);
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error de Login</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <div class="message message-error">
            <h2>Usuario No Encontrado</h2>
            <p>El nombre ingresado no está registrado en el sistema.</p>
        </div>
        <div class="text-center mt-20">
            <a href="login.html" class="btn btn-primary">Volver a intentar</a>
        </div>
        <div class="text-center mt-20">
            <a href="index.html" class="link">¿No tienes cuenta? Regístrate</a>
        </div>
    </div>
</body>

</html>