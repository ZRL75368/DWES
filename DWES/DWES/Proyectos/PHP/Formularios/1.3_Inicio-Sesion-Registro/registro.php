<?php
// 1.3. Formulario de inicio de sesión / registro de usuario

require_once __DIR__ . '/usuarios.php';

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $usuario = campo('usuario');
    $clave = campo('clave');
    $usuarios = leerUsuarios();
    if (!preg_match('/^\w{3,20}$/', $usuario)) {
        $error = 'El usuario debe tener entre 3 y 20 letras o números';
    } elseif (strlen($clave) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres';
    } elseif (isset($usuarios[$usuario])) {
        $error = 'Ese usuario ya existe';
    } else {
        $usuarios[$usuario] = password_hash($clave, PASSWORD_DEFAULT);
        guardarUsuarios($usuarios);
        header('Location: index.php');
        exit;
    }
}
?>
<h1>Registro</h1>
<form method="post">
    <input name="usuario" placeholder="Usuario" required>
    <input type="password" name="clave" placeholder="Contraseña" required>
    <button type="submit">Registrarse</button>
</form>
<p><?= htmlspecialchars($error) ?></p>
<a href="index.php">Iniciar sesión</a>
