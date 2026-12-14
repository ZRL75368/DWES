<?php
// 1.3. Formulario de inicio de sesión / registro de usuario

session_start();
const FICHERO = __DIR__ . '/usuarios.dat.php';

function leerUsuarios(): array
{
    return is_file(FICHERO) ? require FICHERO : [];
}

function guardarUsuarios(array $usuarios): void
{
    file_put_contents(FICHERO, '<?php return ' . var_export($usuarios, true) . ';', LOCK_EX);
}

function campo(string $nombre): string
{
    return is_string($_POST[$nombre] ?? null) ? trim($_POST[$nombre]) : '';
}
