<?php
// Tarea 23: [Tarea] 2. Comercio electrónico

require_once __DIR__ . '/Producto.php';

class Carrito
{
    private array $lineas = [];

    public function agregar(Producto $producto, int $cantidad = 1): void
    {

        $total = ($this->lineas[$producto->getId()]['cantidad'] ?? 0) + $cantidad;
        if ($cantidad < 1 || $total > $producto->getStock()) {
            throw new InvalidArgumentException("Cantidad no disponible de {$producto->getNombre()}");
        }
        $this->lineas[$producto->getId()] = ['producto' => $producto, 'cantidad' => $total];
    }

    public function quitar(Producto $producto): void { unset($this->lineas[$producto->getId()]); }
    public function vaciar(): void { $this->lineas = []; }
    public function getLineas(): array { return $this->lineas; }

    public function total(): float
    {
        $total = 0;
        foreach ($this->lineas as $linea) {
            $total += $linea['producto']->getPrecio() * $linea['cantidad'];
        }
        return $total;
    }
}
