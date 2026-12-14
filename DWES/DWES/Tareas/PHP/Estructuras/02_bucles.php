<?php
// 3.b) Bucles

for ($i = 1; $i <= 10; $i++) {
    echo "7 x $i = " . 7 * $i . '<br>';
}

$n = 3;
while ($n > 0) {
    echo $n--, ' ';
}
echo '<br>';

do {
    echo 'Se ejecuta al menos una vez<br>';
} while (false);

foreach (['PHP', 'MySQL', 'Apache'] as $tecnologia) {
    echo "$tecnologia<br>";
}
