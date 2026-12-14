<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

abstract class Figura {
    abstract public function area(): float;
    public function describir(): string { return static::class . ': ' . $this->area(); }
}
class Cuadrado extends Figura {
    public function __construct(private float $lado) {}
    public function area(): float { return $this->lado ** 2; }
}
echo (new Cuadrado(4))->describir();
