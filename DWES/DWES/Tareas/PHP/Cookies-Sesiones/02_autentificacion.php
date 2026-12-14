<?php
// 2. Principios de la autentificación de usuarios y control de acceso

$usuarios = ['demo' => password_hash('demo', PASSWORD_DEFAULT)];

$usuario = $_SERVER['PHP_AUTH_USER'] ?? '';
$clave = $_SERVER['PHP_AUTH_PW'] ?? '';

if (!isset($usuarios[$usuario]) || !password_verify($clave, $usuarios[$usuario])) {
    header('WWW-Authenticate: Basic realm="Zona privada"');
    header('HTTP/1.1 401 Unauthorized');
    exit('Acceso denegado');
}
echo 'Bienvenido, ' . htmlspecialchars($usuario);
