<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Circulo {
    public const PI = 3.14159265;
    public function __construct(private float $radio) {}
    public function area(): float { return self::PI * $this->radio ** 2; }
}
echo 'Área: ' . round((new Circulo(3))->area(), 2);
