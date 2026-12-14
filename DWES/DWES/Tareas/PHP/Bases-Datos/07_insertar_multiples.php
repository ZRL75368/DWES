<?php
// 7. PHP/PHPOO: Inserción de múltiples registros en MySQL

require_once __DIR__ . '/conexion.php';

$pdo = conectar();
$pdo->beginTransaction();
$pdo->exec("INSERT INTO alumnos (nombre, email, nota) VALUES ('Eva', 'eva@example.com', 9)");
$pdo->exec("INSERT INTO alumnos (nombre, email, nota) VALUES ('Juan', 'juan@example.com', 4)");
$pdo->commit();
echo 'Registros insertados';
