<?php
// 14. PHP/PHPOO: La cláusula LIMIT en MySQL

require_once __DIR__ . '/conexion.php';

mostrar(conectar()->query('SELECT * FROM alumnos ORDER BY nota DESC LIMIT 3'));
