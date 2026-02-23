-- =============================================
-- Script para crear usuario Admin
-- Ejecutar en: if0_40984575_paradigmas (producción)
-- =============================================

-- Insertar usuario admin con acceso completo
-- Este usuario puede gestionar roles de otros usuarios
INSERT INTO `UsuariosSistema` (`username`, `rol`) VALUES
('administrador', 'admin');

-- Verificar que se insertó correctamente
SELECT * FROM UsuariosSistema WHERE rol = 'admin';
