<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Usuario {
    private static int $total = 0;
    public function __construct() { self::$total++; }
    public static function getTotal(): int { return self::$total; }
}
$a = new Usuario();
$b = new Usuario();
echo 'Usuarios creados: ' . Usuario::getTotal();
