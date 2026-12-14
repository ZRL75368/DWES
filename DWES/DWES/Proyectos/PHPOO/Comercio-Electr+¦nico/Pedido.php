<?php
// Tarea 23: [Tarea] 2. Comercio electrónico

require_once __DIR__ . '/Carrito.php';
require_once __DIR__ . '/Usuario.php';

class Pedido
{
    private array $lineas;
    private float $total;

    public function __construct(private int $id, private Usuario $usuario, Carrito $carrito)
    {
        $this->lineas = $carrito->getLineas();
        if (!$this->lineas) {
            throw new InvalidArgumentException('El carrito está vacío');
        }
        $this->total = $carrito->total();
        foreach ($this->lineas as $linea) {
            $linea['producto']->retirarStock($linea['cantidad']);
        }
        $carrito->vaciar();
    }

    public function getId(): int { return $this->id; }
    public function getUsuario(): Usuario { return $this->usuario; }
    public function getLineas(): array { return $this->lineas; }
    public function getTotal(): float { return $this->total; }
}
