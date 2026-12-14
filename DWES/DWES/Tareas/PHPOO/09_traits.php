<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

trait Registro {
    public function log(string $mensaje): string { return static::class . ": $mensaje"; }
}
class Pedido { use Registro; }
class Factura { use Registro; }
echo (new Pedido())->log('creado') . '<br>';
echo (new Factura())->log('emitida');
