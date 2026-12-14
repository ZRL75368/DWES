<?php
// 5. PHP/PHPOO: Inserción de datos en MySQL

require_once __DIR__ . '/conexion.php';

conectar()->exec("INSERT INTO alumnos (nombre, email, nota) VALUES ('Ana', 'ana@example.com', 8)");
echo 'Registro insertado';
