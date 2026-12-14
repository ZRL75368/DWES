<?php
// 5. Carga de archivos/ficheros

$mensaje = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $f = $_FILES['fichero'] ?? null;
    if (!$f || $f['error'] !== UPLOAD_ERR_OK) {
        $mensaje = 'No se ha podido subir el fichero';
    } elseif ($f['size'] > 1048576 || strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) !== 'txt') {
        $mensaje = 'Solo se admiten .txt de hasta 1 MB';
    } else {
        $carpeta = __DIR__ . '/subidas';
        if (!is_dir($carpeta)) {
            mkdir($carpeta);
        }
        $ok = move_uploaded_file($f['tmp_name'], $carpeta . '/' . uniqid() . '.txt');
        $mensaje = $ok ? 'Fichero subido' : 'Error al guardar';
    }
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="fichero" accept=".txt" required>
    <button type="submit">Subir</button>
</form>
<p><?= htmlspecialchars($mensaje) ?></p>
