<?php
// 1.4. Formulario para la subida de fichero/s

$permitidas = ['txt', 'pdf', 'jpg', 'png'];
$mensajes = [];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && is_array($_FILES['ficheros']['name'] ?? null)) {
    $carpeta = __DIR__ . '/subidas';
    if (!is_dir($carpeta)) {
        mkdir($carpeta);
    }
    foreach ($_FILES['ficheros']['name'] as $i => $nombre) {
        $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
        if ($_FILES['ficheros']['error'][$i] !== UPLOAD_ERR_OK) {
            $mensajes[] = "$nombre: error en la subida";
        } elseif (!in_array($extension, $permitidas, true) || $_FILES['ficheros']['size'][$i] > 1048576) {
            $mensajes[] = "$nombre: tipo o tamaño no permitido";
        } else {
            $ok = move_uploaded_file($_FILES['ficheros']['tmp_name'][$i], $carpeta . '/' . uniqid() . ".$extension");
            $mensajes[] = $nombre . ($ok ? ': subido' : ': error al guardar');
        }
    }
}
?>
<h1>Subida de ficheros</h1>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="ficheros[]" multiple required>
    <button type="submit">Subir</button>
</form>
<?php foreach ($mensajes as $m): ?>
    <p><?= htmlspecialchars($m) ?></p>
<?php endforeach; ?>
