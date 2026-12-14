<?php
// 13. PHP/PHPOO: La cláusula UPDATE en MySQL

require_once __DIR__ . '/conexion.php';

$consulta = conectar()->prepare('UPDATE alumnos SET nota = ? WHERE nombre = ?');
$consulta->execute([10, 'Ana']);
echo $consulta->rowCount() . ' registros actualizados';
