<?php
// Tarea 16: [Tarea] GitHub: Proyecto: Centro educativo

require_once __DIR__ . '/Estudiante.php';
require_once __DIR__ . '/Docente.php';

class CentroEducativo
{
    private array $estudiantes = [];
    private array $docentes = [];

    public function __construct(private string $nombre) {}

    public function getNombre(): string { return $this->nombre; }

    public function matricular(Estudiante $e): void { $this->estudiantes[$e->getCodigoAlumno()] = $e; }
    public function contratar(Docente $d): void { $this->docentes[$d->getCodigoDocente()] = $d; }

    public function getEstudiantes(): array { return $this->estudiantes; }
    public function getDocentes(): array { return $this->docentes; }
}
