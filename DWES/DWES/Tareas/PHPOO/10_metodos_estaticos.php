<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Conversor {
    public static function celsiusAFahrenheit(float $c): float { return $c * 9 / 5 + 32; }
}
echo Conversor::celsiusAFahrenheit(25) . ' °F';
