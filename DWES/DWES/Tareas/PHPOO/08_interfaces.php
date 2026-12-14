<?php
// Tarea 12: [Tarea] GitHub: Trabajos: PHP: POO (PHPOO)

interface Saludable { public function saludar(): string; }
class Alumno implements Saludable { public function saludar(): string { return 'Hola, soy alumno'; } }
class Profesor implements Saludable { public function saludar(): string { return 'Hola, soy profesor'; } }
foreach ([new Alumno(), new Profesor()] as $persona) {
    echo $persona->saludar() . '<br>';
}
