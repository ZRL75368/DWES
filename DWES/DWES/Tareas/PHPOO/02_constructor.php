<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Fruta {
    public function __construct(public string $nombre, public string $color) {}
}
$platano = new Fruta('Plátano', 'amarillo');
echo "{$platano->nombre} es {$platano->color}";
