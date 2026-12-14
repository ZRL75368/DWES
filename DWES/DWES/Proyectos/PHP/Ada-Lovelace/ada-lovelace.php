<?php
// Tarea 18: [Tarea] Semana de la Programación y Día de Ada Lovelace

$secciones = [
    ['1. Quién era', 'Augusta Ada King, condesa de Lovelace (Londres, 1815–1852), fue una matemática británica, hija del poeta Lord Byron y de Anne Isabella Milbanke, que impulsó su formación en matemáticas.', 'ada.svg'],
    ['2. Con quién trabajaba', 'Colaboró sobre todo con el matemático Charles Babbage, a quien conoció en 1833. La científica Mary Somerville fue una de sus mentoras.', null],
    ['3. En qué trabajaban', 'En la Máquina Analítica, diseñada por Babbage: una calculadora mecánica de propósito general programable con tarjetas perforadas. Nunca llegó a construirse completa.', 'maquina.svg'],
    ['4. Qué inventó y por qué es importante', 'En 1843 publicó su traducción de un artículo de Luigi Menabrea sobre la máquina, ampliada con sus propias notas. La Nota G describe un método para calcular números de Bernoulli, considerado a menudo el primer programa informático publicado. Además, vio que una máquina así podría manipular símbolos, como la música, y no solo números: la idea en la que se basa la informática actual.', 'algoritmo.svg'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Ada Lovelace</title>
<style>body{font-family:Georgia,serif;max-width:40rem;margin:2rem auto;padding:0 1rem;line-height:1.6}img{max-width:100%}footer{font-size:.85rem;color:#666}</style></head>
<body>
<h1>Ada Lovelace</h1>
<?php foreach ($secciones as [$titulo, $texto, $imagen]): ?>
<section>
    <h2><?= htmlspecialchars($titulo) ?></h2>
    <p><?= htmlspecialchars($texto) ?></p>
    <?php if ($imagen): ?><img src="img/<?= $imagen ?>" alt="<?= htmlspecialchars($titulo) ?>"><?php endif; ?>
</section>
<?php endforeach; ?>
<footer>Página generada en el servidor con PHP el <?= date('d/m/Y') ?>. El Día de Ada Lovelace se celebra el segundo martes de octubre.</footer>
</body>
</html>
