<?php
// 1. PHP/PHPOO: La base de datos MySQL

require_once __DIR__ . '/conexion.php';

echo 'Versión del servidor: ' . conectar(null)->query('SELECT VERSION()')->fetchColumn();
