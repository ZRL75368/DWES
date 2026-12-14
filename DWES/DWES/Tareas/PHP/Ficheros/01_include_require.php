<?php
// 1. Inclusión de archivos/ficheros: Include y Require

require_once __DIR__ . '/cabecera.php';

if ((@include __DIR__ . '/no_existe.php') === false) {
    echo 'include continúa aunque falte el fichero; require detendría el script';
}
