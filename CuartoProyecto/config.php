<?php
/**
 * =============================================
 * CONFIGURACIÓN CENTRALIZADA DEL SISTEMA
 * =============================================
 * 
 * Este archivo contiene:
 * - Conexión a base de datos (local/producción)
 * - Funciones de seguridad
 * - Configuración de sesiones
 */

// ============================================
// CONFIGURACIÓN DE ERRORES
// ============================================
// En producción, cambiar a 0 para ocultar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ============================================
// DETECCIÓN DE ENTORNO (LOCAL/PRODUCCIÓN)
// ============================================
$entorno = (
    $_SERVER['SERVER_NAME'] === 'localhost' ||
    $_SERVER['SERVER_NAME'] === '127.0.0.1' ||
    strpos($_SERVER['SERVER_NAME'], '192.168.') === 0
) ? 'local' : 'produccion';

// ============================================
// CREDENCIALES DE BASE DE DATOS
// ============================================
if ($entorno === 'local') {
    // ENTORNO LOCAL (XAMPP)
    define('DB_SERVER', 'localhost');
    define('DB_USER', 'serge');
    define('DB_PASS', 'sergito1');
    define('DB_NAME', 'ejemplos');
} else {
    // ENTORNO DE PRODUCCIÓN (InfinityFree)
    define('DB_SERVER', 'sql213.infinityfree.com');
    define('DB_USER', 'if0_40984575');
    define('DB_PASS', 'HTFCnccjI5X');
    define('DB_NAME', 'if0_40984575_paradigmas');
}

// ============================================
// CONEXIÓN A LA BASE DE DATOS
// ============================================
$conn = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    // En producción, no mostrar detalles del error
    if ($entorno === 'produccion') {
        die("Error de conexión. Por favor, intente más tarde.");
    } else {
        die("Error de conexión: " . $conn->connect_error);
    }
}

// Configurar charset UTF-8 para prevenir problemas de encoding
$conn->set_charset("utf8mb4");

// ============================================
// CONFIGURACIÓN DE SEGURIDAD DE SESIONES
// ============================================
if (session_status() === PHP_SESSION_NONE) {
    // Configurar cookies de sesión seguras
    ini_set('session.cookie_httponly', 1);  // Previene acceso JavaScript a cookies
    ini_set('session.use_only_cookies', 1); // Solo usar cookies para sesiones
    ini_set('session.cookie_samesite', 'Strict'); // Previene CSRF

    // En producción con HTTPS, descomentar:
    // ini_set('session.cookie_secure', 1);

    session_start();
}

// ============================================
// FUNCIONES DE SEGURIDAD
// ============================================

/**
 * Sanitiza input para prevenir XSS
 * @param string $data Dato a sanitizar
 * @return string Dato sanitizado
 */
function sanitizar($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Genera token CSRF
 * @return string Token CSRF
 */
function generarTokenCSRF()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Valida token CSRF
 * @param string $token Token a validar
 * @return bool True si es válido
 */
function validarTokenCSRF($token)
{
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Regenera token CSRF después de usarlo
 */
function regenerarTokenCSRF()
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Verifica si el usuario está logueado
 * @return bool True si está logueado
 */
function estaLogueado()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['rol']);
}

/**
 * Verifica si el usuario es admin
 * @return bool True si es admin
 */
function esAdmin()
{
    return estaLogueado() && $_SESSION['rol'] === 'admin';
}

/**
 * Redirige si no está logueado
 */
function requiereLogin()
{
    if (!estaLogueado()) {
        header("Location: login.html");
        exit();
    }
}

/**
 * Redirige si no es admin
 */
function requiereAdmin()
{
    requiereLogin();
    if (!esAdmin()) {
        header("Location: lista_vista.php");
        exit();
    }
}


function validarId($valor)
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    return $id !== false ? $id : false;
}

/**
 * Registra intentos de login fallidos (protección contra fuerza bruta)
 * @param string $username Usuario que intentó login
 */
function registrarIntentoFallido($username)
{
    if (!isset($_SESSION['login_intentos'])) {
        $_SESSION['login_intentos'] = [];
    }

    $ahora = time();
    $_SESSION['login_intentos'][] = $ahora;

    // Limpiar intentos mayores a 15 minutos
    $_SESSION['login_intentos'] = array_filter(
        $_SESSION['login_intentos'],
        function ($tiempo) use ($ahora) {
            return ($ahora - $tiempo) < 900; // 15 minutos
        }
    );
}


function estaBloqueadoPorIntentos()
{
    if (!isset($_SESSION['login_intentos'])) {
        return false;
    }
    return count($_SESSION['login_intentos']) >= 5; // Máximo 5 intentos en 15 min
}


function limpiarIntentosLogin()
{
    unset($_SESSION['login_intentos']);
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Variable para indicar entorno actual (útil para debugging)
define('ENTORNO', $entorno);
?>