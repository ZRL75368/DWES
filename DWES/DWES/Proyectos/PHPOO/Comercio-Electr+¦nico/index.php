<?php
// Tarea 23: [Tarea] 2. Comercio electrónico

require_once __DIR__ . '/Pedido.php';

$teclado = new Producto(1, 'Teclado', 24.95, 10);
$raton = new Producto(2, 'Ratón', 12.50, 5);
$carrito = new Carrito();
$carrito->agregar($teclado, 2);
$carrito->agregar($raton);
$pedido = new Pedido(1, new Usuario(1, 'Ana', 'ana@example.com'), $carrito);

echo '<h1>Pedido ' . $pedido->getId() . ' de ' . htmlspecialchars($pedido->getUsuario()->getNombre()) . '</h1><ul>';
foreach ($pedido->getLineas() as $linea) {
    echo '<li>' . $linea['cantidad'] . ' x ' . htmlspecialchars($linea['producto']->getNombre()) . '</li>';
}
echo '</ul><p>Total: ' . number_format($pedido->getTotal(), 2, ',', '.') . ' €</p>';
echo '<p>Stock de teclados: ' . $teclado->getStock() . '</p>';
