<?php
// 8. PHP/PHPOO: Sentencias preparadas de MySQL

require_once __DIR__ . '/conexion.php';

$consulta = conectar()->prepare('INSERT INTO alumnos (nombre, email, nota) VALUES (:nombre, :email, :nota)');
$consulta->execute(['nombre' => 'Sara', 'email' => 'sara@example.com', 'nota' => 7]);
echo 'Registro insertado';
