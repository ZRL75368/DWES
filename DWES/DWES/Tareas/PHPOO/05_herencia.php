<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

class Animal {
    public function __construct(protected string $nombre) {}
    public function hablar(): string { return "{$this->nombre} hace un sonido"; }
}
class Perro extends Animal {
    public function hablar(): string { return "{$this->nombre} ladra"; }
}
echo (new Animal('Bicho'))->hablar() . '<br>';
echo (new Perro('Toby'))->hablar();
