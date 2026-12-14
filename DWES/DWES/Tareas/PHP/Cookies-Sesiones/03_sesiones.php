<?php
// 4. Manejo de sesiones

session_start();

if (isset($_POST['reiniciar'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: 03_sesiones.php');
    exit;
}
$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;
?>
<p>Visitas en esta sesión: <?= $_SESSION['visitas'] ?></p>
<form method="post"><button name="reiniciar">Cerrar sesión</button></form>
