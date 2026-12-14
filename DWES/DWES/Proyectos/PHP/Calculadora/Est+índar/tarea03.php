<?php
// Tarea 19: [Tarea] 2. Calculadora estándar

$a = 20;
$b = 4;
echo "$a + $b = " . ($a + $b) . "<br>";
echo "$a - $b = " . ($a - $b) . "<br>";
echo "$a * $b = " . ($a * $b) . "<br>";
echo "$a / $b = " . ($b != 0 ? $a / $b : "Error: división por cero");
