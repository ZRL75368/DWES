<?php
// Tarea 23: [Tarea] 2. Comercio electrónico

class Producto
{
    public function __construct(
        private int $id,
        private string $nombre,
        private float $precio,
        private int $stock
    ) {
        if ($precio < 0 || $stock < 0) {
            throw new InvalidArgumentException('Precio y stock no pueden ser negativos');
        }
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getPrecio(): float { return $this->precio; }
    public function getStock(): int { return $this->stock; }

    public function retirarStock(int $cantidad): void
    {
        if ($cantidad < 1 || $cantidad > $this->stock) {
            throw new InvalidArgumentException("No hay stock suficiente de {$this->nombre}");
        }
        $this->stock -= $cantidad;
    }
}
