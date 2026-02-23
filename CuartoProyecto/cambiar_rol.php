<?php
require_once 'config.php';

// Verificar que es admin
requiereAdmin();

// Validar parámetros
$id = validarId($_GET['id'] ?? null);
$accion = sanitizar($_GET['accion'] ?? '');

if (!$id || !in_array($accion, ['promover', 'degradar'])) {
    header("Location: lista_admin.php");
    exit();
}

// No permitir cambiar el rol del usuario actual
if ($id == $_SESSION['user_id']) {
    header("Location: lista_admin.php");
    exit();
}

// Determinar nuevo rol
$nuevo_rol = ($accion === 'promover') ? 'admin' : 'vista';

// Actualizar rol en la base de datos
$stmt = $conn->prepare("UPDATE UsuariosSistema SET rol = ? WHERE id = ?");
$stmt->bind_param("si", $nuevo_rol, $id);

if ($stmt->execute()) {
    header("Location: lista_admin.php");
} else {
    echo "Error al cambiar rol: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>