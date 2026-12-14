<?php
// 6. PHP/PHPOO: Obtención del último ID insertado en MySQL

require_once __DIR__ . '/conexion.php';

$pdo = conectar();
$pdo->exec("INSERT INTO alumnos (nombre, email, nota) VALUES ('Luis', 'luis@example.com', 6)");
echo 'Último ID: ' . $pdo->lastInsertId();
