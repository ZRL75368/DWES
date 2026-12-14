<?php
// Tarea 15: [Tarea] Clase Docente

require_once __DIR__ . '/Persona.php';

class Docente extends Persona
{
    public function __construct(
        string $dni, string $nombre, string $apellidos, string $sexo,
        string $nacionalidad, string $fechaNac, string $emision, string $validez, string $numSoporte,
        private string $codigoDocente,
        private string $aula
    ) {
        parent::__construct($dni, $nombre, $apellidos, $sexo, $nacionalidad, $fechaNac, $emision, $validez, $numSoporte);
    }

    public function __destruct() { parent::__destruct(); }

    public function getCodigoDocente(): string { return $this->codigoDocente; }
    public function setCodigoDocente(string $codigoDocente): void { $this->codigoDocente = $codigoDocente; }
    public function getAula(): string { return $this->aula; }
    public function setAula(string $aula): void { $this->aula = $aula; }
}
