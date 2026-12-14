<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

namespace Instituto\Modelos {
    class Modulo { public function nombre(): string { return 'DWES'; } }
}
namespace {
    use Instituto\Modelos\Modulo;
    echo (new Modulo())->nombre();
}
