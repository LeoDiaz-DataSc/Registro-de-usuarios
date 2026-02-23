# Manual Técnico
## Sistema de Gestión de Usuarios

---

## Índice
1. [Descripción General](#descripción-general)
2. [Arquitectura del Sistema](#arquitectura-del-sistema)
3. [Requisitos del Sistema](#requisitos-del-sistema)
4. [Base de Datos](#base-de-datos)
5. [Estructura de Archivos](#estructura-de-archivos)
6. [Configuración](#configuración)
7. [Seguridad](#seguridad)
8. [API de Funciones](#api-de-funciones)
9. [Despliegue](#despliegue)

---

## Descripción General

### Propósito
Sistema web para la gestión de usuarios con autenticación basada en roles (Administrador/Vista).

### Tecnologías Utilizadas
| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| PHP | 7.4+ | Backend y lógica de negocio |
| MySQL/MariaDB | 5.7+ | Base de datos |
| HTML5 | - | Estructura de páginas |
| CSS3 | - | Estilos visuales |
| JavaScript | ES6 | Validaciones cliente |

---

## Arquitectura del Sistema

```
┌─────────────────────────────────────────────────────────┐
│                    CLIENTE (Navegador)                   │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌─────────┐    │
│  │ HTML    │  │ CSS     │  │ JS      │  │ Forms   │    │
│  └─────────┘  └─────────┘  └─────────┘  └─────────┘    │
└─────────────────────────────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────┐
│                    SERVIDOR WEB (Apache)                 │
│  ┌─────────────────────────────────────────────────┐   │
│  │                    PHP 7.4+                      │   │
│  │  ┌──────────┐  ┌──────────┐  ┌──────────┐      │   │
│  │  │config.php│  │ login.php│  │ CRUD.php │      │   │
│  │  └──────────┘  └──────────┘  └──────────┘      │   │
│  └─────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────┐
│                    BASE DE DATOS (MySQL)                 │
│  ┌─────────────────┐  ┌─────────────────────────────┐  │
│  │    Usuarios     │  │     UsuariosSistema         │  │
│  │ (Registros)     │  │ (Login/Roles)               │  │
│  └─────────────────┘  └─────────────────────────────┘  │
└─────────────────────────────────────────────────────────┘
```

---

## Requisitos del Sistema

### Servidor
- Apache 2.4+ o Nginx
- PHP 7.4 o superior
- MySQL 5.7+ o MariaDB 10.3+
- Módulos PHP: mysqli, session

### Cliente
- Navegador web moderno (Chrome, Firefox, Edge, Safari)
- JavaScript habilitado

---

## Base de Datos

### Diagrama Entidad-Relación

```
┌─────────────────────────┐     ┌─────────────────────────┐
│       Usuarios          │     │    UsuariosSistema      │
├─────────────────────────┤     ├─────────────────────────┤
│ id (PK, INT, AUTO)      │     │ id (PK, INT, AUTO)      │
│ nombre (VARCHAR 100)    │     │ username (VARCHAR 50)   │
│ newsletter (TINYINT)    │     │ password (VARCHAR 255)  │
│ genero (VARCHAR 10)     │     │ rol (ENUM admin/vista)  │
│ pais (VARCHAR 50)       │     │ fecha_creacion (TIMESTAMP)
│ fecha_nacimiento (DATE) │     └─────────────────────────┘
│ fecha_registro (TIMESTAMP)
└─────────────────────────┘
```

### Script de Creación

```sql
-- Tabla Usuarios (Registros de personas)
CREATE TABLE Usuarios (
  id int(11) NOT NULL AUTO_INCREMENT,
  nombre varchar(100) NOT NULL,
  newsletter tinyint(1) NOT NULL DEFAULT 0,
  genero varchar(10) NOT NULL,
  pais varchar(50) NOT NULL,
  fecha_nacimiento date NOT NULL,
  fecha_registro timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (id)
);

-- Tabla UsuariosSistema (Autenticación)
CREATE TABLE UsuariosSistema (
  id int(11) NOT NULL AUTO_INCREMENT,
  username varchar(50) NOT NULL UNIQUE,
  password varchar(255) DEFAULT NULL,
  rol ENUM('admin', 'vista') NOT NULL DEFAULT 'vista',
  fecha_creacion timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (id)
);
```

---

## Estructura de Archivos

```
CuartoProyecto/
├── config.php              # Configuración centralizada
├── database.sql            # Script de base de datos
├── crear_admin.sql         # Script para crear admin
├── styles.css              # Estilos CSS
│
├── index.html              # Formulario de registro
├── alta.php                # Procesa registro
│
├── login.html              # Formulario de login
├── login.php               # Procesa login
├── logout.php              # Cierra sesión
│
├── lista_admin.php         # Panel admin - usuarios sistema
├── lista_vista.php         # Panel vista - solo lectura
├── lista_registros.php     # Admin - CRUD registros
│
├── editar.php              # Editar registro
├── eliminar.php            # Eliminar registro
├── cambiar_rol.php         # Cambiar rol usuario sistema
├── eliminar_sistema.php    # Eliminar usuario sistema
├── agregar_sistema.php     # Agregar usuario al sistema
│
└── docs/
    ├── manual_usuario.md   # Este documento
    └── manual_tecnico.md   # Manual técnico
```

---

## Configuración

### Archivo config.php

```php
// Detección automática de entorno
$entorno = ($_SERVER['SERVER_NAME'] === 'localhost') 
    ? 'local' : 'produccion';

// Credenciales según entorno
if ($entorno === 'local') {
    define('DB_SERVER', 'localhost');
    define('DB_USER', 'serge');
    define('DB_PASS', 'sergito1');
    define('DB_NAME', 'ejemplos');
} else {
    define('DB_SERVER', 'sql213.infinityfree.com');
    define('DB_USER', 'if0_40984575');
    define('DB_PASS', '********');
    define('DB_NAME', 'if0_40984575_paradigmas');
}
```

---

## Seguridad

### Medidas Implementadas

| Medida | Implementación | Archivo |
|--------|----------------|---------|
| SQL Injection | Prepared Statements | Todos los PHP |
| XSS | htmlspecialchars() | config.php |
| Brute Force | Límite de intentos | login.php |
| Session Hijacking | HttpOnly cookies | config.php |
| Clickjacking | X-Frame-Options | config.php |

### Funciones de Seguridad

```php
// Sanitización de entrada
function sanitizar($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validación de ID
function validarId($valor) {
    return filter_var($valor, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
}

// Protección de rutas
function requiereAdmin() {
    requiereLogin();
    if ($_SESSION['rol'] !== 'admin') {
        header("Location: lista_vista.php");
        exit();
    }
}
```

### Headers de Seguridad

```php
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
```

---

## API de Funciones

### config.php - Funciones Disponibles

| Función | Parámetros | Retorno | Descripción |
|---------|------------|---------|-------------|
| `sanitizar($data)` | string | string | Limpia entrada contra XSS |
| `validarId($valor)` | mixed | int\|false | Valida ID positivo |
| `estaLogueado()` | - | bool | Verifica sesión activa |
| `esAdmin()` | - | bool | Verifica rol admin |
| `requiereLogin()` | - | void | Redirige si no logueado |
| `requiereAdmin()` | - | void | Redirige si no es admin |
| `registrarIntentoFallido($user)` | string | void | Registra intento fallido |
| `estaBloqueadoPorIntentos()` | - | bool | Verifica bloqueo |
| `limpiarIntentosLogin()` | - | void | Limpia intentos |

---

## Despliegue

### Requisitos Previos
1. Servidor con PHP 7.4+ y MySQL
2. Acceso FTP o panel de control

### Pasos de Instalación

1. **Subir archivos**
   ```
   Subir todos los archivos PHP, HTML, CSS al servidor
   ```

2. **Crear base de datos**
   ```sql
   -- Ejecutar database.sql en phpMyAdmin
   ```

3. **Crear usuario admin**
   ```sql
   -- Ejecutar crear_admin.sql
   INSERT INTO UsuariosSistema (username, rol) 
   VALUES ('administrador', 'admin');
   ```

4. **Configurar credenciales**
   - Editar `config.php` con las credenciales del servidor

5. **Verificar permisos**
   - Archivos: 644
   - Directorios: 755

### Variables de Entorno

| Variable | Local | Producción |
|----------|-------|------------|
| DB_SERVER | localhost | sql213.infinityfree.com |
| DB_USER | serge | if0_40984575 |
| DB_NAME | ejemplos | if0_40984575_paradigmas |

---

## Mantenimiento

### Logs de Error
- En desarrollo: Los errores se muestran en pantalla
- En producción: Los errores se ocultan al usuario

### Respaldos
- Realizar backup de la base de datos periódicamente
- Exportar desde phpMyAdmin

---

*Documento generado el 31 de Enero de 2026*
*Sistema de Gestión de Usuarios v2.0*
