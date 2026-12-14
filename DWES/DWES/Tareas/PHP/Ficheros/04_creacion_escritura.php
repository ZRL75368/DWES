<?php
// 4. Creación/escritura de archivos/ficheros

$ruta = __DIR__ . '/nuevo.txt';

$fichero = fopen($ruta, 'w') or exit('No se puede crear el fichero');
fwrite($fichero, "Primera línea\n");
fclose($fichero);

$fichero = fopen($ruta, 'a') or exit('No se puede abrir el fichero');
fwrite($fichero, "Segunda línea\n");
fclose($fichero);

echo nl2br(htmlspecialchars(file_get_contents($ruta)));
