<?php
// Conexión común para los ejercicios

function conectar(?string $bd = 'instituto'): PDO
{
    $dsn = 'mysql:host=localhost;charset=utf8mb4' . ($bd ? ";dbname=$bd" : '');
    return new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

function mostrar(iterable $filas): void
{
    foreach ($filas as $f) {
        echo htmlspecialchars("{$f['id']}: {$f['nombre']} ({$f['email']}) {$f['nota']}") . '<br>';
    }
}
