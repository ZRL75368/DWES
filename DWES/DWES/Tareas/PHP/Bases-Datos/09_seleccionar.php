<?php
// 9. PHP/PHPOO: Selección de datos de una base de datos MySQL

require_once __DIR__ . '/conexion.php';

mostrar(conectar()->query('SELECT * FROM alumnos'));
