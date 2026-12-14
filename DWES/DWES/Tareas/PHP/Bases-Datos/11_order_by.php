<?php
// 11. PHP/PHPOO: La cláusula ORDER BY en MySQL

require_once __DIR__ . '/conexion.php';

mostrar(conectar()->query('SELECT * FROM alumnos ORDER BY nombre ASC'));
