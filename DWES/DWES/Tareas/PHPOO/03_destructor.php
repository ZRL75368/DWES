<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Fruta {
    public function __construct(private string $nombre) {}
    public function __destruct() { echo "Se destruye {$this->nombre}<br>"; }
}
$f = new Fruta('Kiwi');
unset($f);
echo 'Fin del script';
