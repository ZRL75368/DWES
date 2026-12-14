<?php
// 12. PHP/PHPOO: La cláusula DELETE en MySQL

require_once __DIR__ . '/conexion.php';

$consulta = conectar()->prepare('DELETE FROM alumnos WHERE nombre = ?');
$consulta->execute(['Juan']);
echo $consulta->rowCount() . ' registros borrados';
