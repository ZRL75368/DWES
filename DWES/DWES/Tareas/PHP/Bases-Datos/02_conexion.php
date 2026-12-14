<?php
// 2. PHP/PHPOO: Conexión con MySQL

require_once __DIR__ . '/conexion.php';

try {
    conectar(null);
    echo 'Conexión correcta';
} catch (PDOException $e) {
    echo 'Error de conexión';
}
