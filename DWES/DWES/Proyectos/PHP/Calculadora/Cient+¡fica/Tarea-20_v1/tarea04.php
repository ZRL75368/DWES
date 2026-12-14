<?php
// Tarea 20: [Tarea] 3. Calculadora científica v1

$a = 10;
$b = 3;

echo "Suma: $a + $b = " . ($a + $b) . "<br>";
echo "Resta: $a - $b = " . ($a - $b) . "<br>";
echo "Multiplicación: $a * $b = " . ($a * $b) . "<br>";
echo "División: $a / $b = " . ($b != 0 ? round($a / $b, 4) : "Error: división por cero") . "<br>";
echo "Módulo: $a % $b = " . ($b != 0 ? $a % $b : "Error: división por cero") . "<br>";
echo "Potencia: $a ** $b = " . ($a ** $b) . "<br>";
echo "Raíz cuadrada de $a = " . round(sqrt($a), 4) . "<br>";
