<?php
// Tarea 23: [Tarea] 2. Comercio electrónico

class Usuario
{
    public function __construct(private int $id, private string $nombre, private string $email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Correo no válido');
        }
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getEmail(): string { return $this->email; }
}
