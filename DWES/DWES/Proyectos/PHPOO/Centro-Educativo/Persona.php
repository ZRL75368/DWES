<?php
// Tarea 13: [Tarea] Clase Persona

class Persona
{
    public function __construct(
        private string $dni,
        private string $nombre,
        private string $apellidos,
        private string $sexo,
        private string $nacionalidad,
        private string $fechaNac,
        private string $emision,
        private string $validez,
        private string $numSoporte
    ) {}

    public function __destruct() {}

    public function getDni(): string { return $this->dni; }
    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getSexo(): string { return $this->sexo; }
    public function getNacionalidad(): string { return $this->nacionalidad; }
    public function getFechaNac(): string { return $this->fechaNac; }
    public function getEmision(): string { return $this->emision; }
    public function getValidez(): string { return $this->validez; }
    public function getNumSoporte(): string { return $this->numSoporte; }

    public function setDni(string $dni): void { $this->dni = $dni; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setApellidos(string $apellidos): void { $this->apellidos = $apellidos; }
    public function setSexo(string $sexo): void { $this->sexo = $sexo; }
    public function setNacionalidad(string $nacionalidad): void { $this->nacionalidad = $nacionalidad; }
    public function setFechaNac(string $fechaNac): void { $this->fechaNac = $fechaNac; }
    public function setEmision(string $emision): void { $this->emision = $emision; }
    public function setValidez(string $validez): void { $this->validez = $validez; }
    public function setNumSoporte(string $numSoporte): void { $this->numSoporte = $numSoporte; }

    public function getNombreCompleto(): string
    {
        return "{$this->nombre} {$this->apellidos}";
    }
}
