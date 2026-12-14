<?php
// Tarea 17: [Tarea] GitHub: Proyecto: Calculadora

class Calculadora
{
    public const OPERACIONES = [
        'suma' => 'Suma (+)',
        'resta' => 'Resta (-)',
        'multiplicacion' => 'Multiplicación (*)',
        'division' => 'División (/)',
        'modulo' => 'Módulo (%)',
        'potencia' => 'Potencia (**)',
        'raiz' => 'Raíz cuadrada del primer número',
    ];

    public function calcular(float $a, float $b, string $operacion): float
    {
        $resultado = match ($operacion) {
            'suma' => $a + $b,
            'resta' => $a - $b,
            'multiplicacion' => $a * $b,
            'division' => $b != 0 ? $a / $b : throw new InvalidArgumentException('No se puede dividir entre cero'),
            'modulo' => $b != 0 ? fmod($a, $b) : throw new InvalidArgumentException('No se puede dividir entre cero'),
            'potencia' => $a ** $b,
            'raiz' => $a >= 0 ? sqrt($a) : throw new InvalidArgumentException('No hay raíz real de un número negativo'),
            default => throw new InvalidArgumentException('Operación no válida'),
        };
        if (!is_finite($resultado)) {
            throw new InvalidArgumentException('El resultado no es un número representable');
        }
        return $resultado;
    }
}
