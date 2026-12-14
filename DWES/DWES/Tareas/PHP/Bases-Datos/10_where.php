<?php
// 10. PHP/PHPOO: La cláusula WHERE en MySQL

require_once __DIR__ . '/conexion.php';

$consulta = conectar()->prepare('SELECT * FROM alumnos WHERE nota >= ?');
$consulta->execute([7]);
mostrar($consulta);
