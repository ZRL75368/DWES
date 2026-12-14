<?php
// 2. Manejo de archivos/ficheros

$ruta = __DIR__ . '/datos.txt';
file_put_contents($ruta, "PHP\nMySQL\n");

echo file_exists($ruta) ? 'El fichero existe<br>' : 'El fichero no existe<br>';
echo 'Tamaño: ' . filesize($ruta) . ' bytes<br>';
echo nl2br(htmlspecialchars(file_get_contents($ruta)));
