<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

function listar(iterable $elementos): void {
    foreach ($elementos as $e) { echo "$e<br>"; }
}
function generar(): iterable { yield 'uno'; yield 'dos'; }

listar(['PHP', 'MySQL']);
listar(generar());
