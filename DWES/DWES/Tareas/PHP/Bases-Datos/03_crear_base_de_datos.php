<?php
// 3. PHP/PHPOO: Creación de una base de datos MySQL

require_once __DIR__ . '/conexion.php';

conectar(null)->exec('CREATE DATABASE IF NOT EXISTS instituto CHARACTER SET utf8mb4');
echo 'Base de datos creada';
