-- =============================================
-- BASE DE DATOS: ejemplos (local) / if0_40984575_XXX (producción)
-- Sistema de Gestión de Usuarios v2
-- =============================================

-- Tabla de usuarios registrados (personas)
DROP TABLE IF EXISTS `Usuarios`;
CREATE TABLE `Usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `newsletter` tinyint(1) NOT NULL DEFAULT 0,
  `genero` varchar(10) NOT NULL,
  `pais` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabla de usuarios del sistema (para login y gestión)
DROP TABLE IF EXISTS `UsuariosSistema`;
CREATE TABLE `UsuariosSistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) DEFAULT NULL,
  `rol` ENUM('admin', 'vista') NOT NULL DEFAULT 'vista',
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insertar usuario admin inicial
-- IMPORTANTE: El admin debe ingresar con su username en el login
INSERT INTO `UsuariosSistema` (`username`, `rol`) VALUES
('admin', 'admin');

-- Insertar algunos usuarios de ejemplo en la tabla Usuarios
-- Estos usuarios pueden hacer login con su nombre completo
INSERT INTO `Usuarios` (`nombre`, `newsletter`, `genero`, `pais`, `fecha_nacimiento`) VALUES
('Juan Pérez García', 1, 'masculino', 'mexico', '1990-05-15'),
('María López Hernández', 0, 'femenino', 'espana', '1985-08-22'),
('Carlos Rodríguez', 1, 'masculino', 'argentina', '1995-03-10');
