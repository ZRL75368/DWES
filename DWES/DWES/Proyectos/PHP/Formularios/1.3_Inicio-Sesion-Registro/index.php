<?php
// 1.3. Formulario de inicio de sesión / registro de usuario

require_once __DIR__ . '/usuarios.php';

$error = '';
if (isset($_POST['salir'])) {
    $_SESSION = [];
    session_destroy();
} elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $usuarios = leerUsuarios();
    $usuario = campo('usuario');
    if (isset($usuarios[$usuario]) && password_verify(campo('clave'), $usuarios[$usuario])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>
<?php if (isset($_SESSION['usuario'])): ?>
    <p>Hola, <?= htmlspecialchars($_SESSION['usuario']) ?></p>
    <form method="post"><button name="salir">Cerrar sesión</button></form>
<?php else: ?>
    <h1>Iniciar sesión</h1>
    <form method="post">
        <input name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>
    <p><?= htmlspecialchars($error) ?></p>
    <a href="registro.php">Crear cuenta</a>
<?php endif; ?>
