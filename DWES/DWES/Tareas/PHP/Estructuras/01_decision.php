<?php
// 3.a) Mecanismos de decisión

$nota = 7;

if ($nota >= 9) {
    echo 'Sobresaliente';
} elseif ($nota >= 7) {
    echo 'Notable';
} elseif ($nota >= 5) {
    echo 'Aprobado';
} else {
    echo 'Suspenso';
}
echo '<br>';

$dia = 3;
switch ($dia) {
    case 6:
    case 7:
        echo 'Fin de semana';
        break;
    default:
        echo 'Día laborable';
}
echo '<br>';
echo $nota % 2 === 0 ? 'Par' : 'Impar';
