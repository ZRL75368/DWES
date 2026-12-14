<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Fruta {
    public string $nombre;
    public string $color;
}
$manzana = new Fruta();
$manzana->nombre = 'Manzana';
$manzana->color = 'roja';
echo "{$manzana->nombre} es {$manzana->color}<br>";
var_dump($manzana instanceof Fruta);
