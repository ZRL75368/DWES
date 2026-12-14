<?php
// Tarea 21: [Tarea] 3. Calculadora científica v2

const NUM_PI = 3.14159265358979;
const NUM_E = 2.71828182845905;

$a = 10;
$b = 3;

echo "Suma: $a + $b = " . ($a + $b) . "<br>";
echo "Resta: $a - $b = " . ($a - $b) . "<br>";
echo "Multiplicación: $a * $b = " . ($a * $b) . "<br>";
echo "División: $a / $b = " . ($b != 0 ? round($a / $b, 4) : "Error: división por cero") . "<br>";
echo "Módulo: $a % $b = " . ($b != 0 ? $a % $b : "Error: división por cero") . "<br>";
echo "Potencia: $a ** $b = " . ($a ** $b) . "<br>";
echo "Raíz cuadrada de $a = " . round(sqrt($a), 4) . "<br>";

echo "Número pi = " . NUM_PI . "<br>";
echo "Número e = " . NUM_E . "<br>";
echo "Área de un círculo de radio $b = " . round(NUM_PI * $b ** 2, 4) . "<br>";
echo "e elevado a $b = " . round(NUM_E ** $b, 4) . "<br>";
