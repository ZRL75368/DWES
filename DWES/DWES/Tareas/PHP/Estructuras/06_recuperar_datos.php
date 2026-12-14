<?php
// 3.f) Recuperar la información del formulario

$nombre = trim((string) ($_POST['nombre'] ?? ''));
$edad = filter_var($_POST['edad'] ?? null, FILTER_VALIDATE_INT);

if ($nombre === '' || $edad === false) {
    echo 'Faltan datos. <a href="05_formularios.php">Volver</a>';
} else {
    echo htmlspecialchars($nombre) . " tiene $edad años";
}
