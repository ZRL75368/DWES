<?php
// 4. PHP/PHPOO: Creación de una tabla usando MySQL

require_once __DIR__ . '/conexion.php';

conectar()->exec('CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    nota INT NOT NULL DEFAULT 0
)');
echo 'Tabla creada';
