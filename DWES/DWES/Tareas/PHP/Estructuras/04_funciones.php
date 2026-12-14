<?php
// 3.d) Funciones

function saludar(string $nombre = 'mundo'): string
{
    return "Hola $nombre";
}

function factorial(int $n): int
{
    return $n <= 1 ? 1 : $n * factorial($n - 1);
}

function sumar(int ...$numeros): int
{
    return array_sum($numeros);
}

echo saludar() . '<br>';
echo saludar('Teo') . '<br>';
echo factorial(5) . '<br>';
echo sumar(1, 2, 3, 4);
