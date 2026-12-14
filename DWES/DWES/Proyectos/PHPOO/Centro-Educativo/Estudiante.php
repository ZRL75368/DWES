<?php
// Tarea 14: [Tarea] Clase Estudiante

require_once __DIR__ . '/Persona.php';

class Estudiante extends Persona
{
    public function __construct(
        string $dni, string $nombre, string $apellidos, string $sexo,
        string $nacionalidad, string $fechaNac, string $emision, string $validez, string $numSoporte,
        private string $codigoAlumno
    ) {
        parent::__construct($dni, $nombre, $apellidos, $sexo, $nacionalidad, $fechaNac, $emision, $validez, $numSoporte);
    }

    public function __destruct() { parent::__destruct(); }

    public function getCodigoAlumno(): string { return $this->codigoAlumno; }
    public function setCodigoAlumno(string $codigoAlumno): void { $this->codigoAlumno = $codigoAlumno; }
}
