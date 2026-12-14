<?php
// 3. Apertura/lectura/cierre de archivos/ficheros

$ruta = __DIR__ . '/datos.txt';
if (!file_exists($ruta)) {
    file_put_contents($ruta, "PHP\nMySQL\n");
}

$fichero = fopen($ruta, 'r') or exit('No se puede abrir el fichero');
while (($linea = fgets($fichero)) !== false) {
    echo htmlspecialchars($linea) . '<br>';
}
fclose($fichero);
