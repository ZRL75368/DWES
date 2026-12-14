<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Cuenta {
    public string $titular = 'Ana';
    protected string $tipo = 'ahorro';
    private float $saldo = 0;

    public function ingresar(float $cantidad): void {
        if ($cantidad > 0) { $this->saldo += $cantidad; }
    }
    public function getSaldo(): float { return $this->saldo; }
}
$c = new Cuenta();
$c->ingresar(50);
echo "{$c->titular}: {$c->getSaldo()} €";
