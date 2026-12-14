<?php
// 3.c) Matrices (arrays)

$notas = [6, 8, 5, 9];
$notas[] = 7;
sort($notas);
echo implode(', ', $notas) . '<br>';
echo 'Media: ' . array_sum($notas) / count($notas) . '<br>';

$capitales = ['España' => 'Madrid', 'Francia' => 'París', 'Portugal' => 'Lisboa'];
ksort($capitales);
foreach ($capitales as $pais => $capital) {
    echo "$pais: $capital<br>";
}

$matriz = [[1, 2, 3], [4, 5, 6]];
foreach ($matriz as $fila) {
    echo implode(' ', $fila) . '<br>';
}
