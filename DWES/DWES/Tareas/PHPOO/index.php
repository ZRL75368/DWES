<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

echo '<h1>PHP Orientado a Objetos</h1><ul>';
foreach (glob(__DIR__ . '/[0-9]*.php') as $fichero) {
    $n = htmlspecialchars(basename($fichero));
    echo "<li><a href=\"$n\">$n</a></li>";
}
echo '</ul>';
