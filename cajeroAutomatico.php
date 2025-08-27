<?php

$usuarioValido = "GENERICO";
$pinValido = "4326";
$saldo = 10000;

$usuarioIngresado = "GENERICO"; 
$pinIngresado = "4326"; 

if ($usuarioIngresado !== $usuarioValido || $pinIngresado !== $pinValido) {
    echo "El pin es incorrecto.";
    exit;
}

echo "Bienvenido, $usuarioIngresado<br>";
echo "Saldo inicial: $saldo<br><br>";

$deposito = 2000;
$saldo += $deposito;
echo "Depositaste $deposito. Saldo actual: $saldo<br>";

$extraccion = 5000;
if ($extraccion <= $saldo) {
    $saldo -= $extraccion;
    echo "Extrajiste $extraccion. Saldo actual: $saldo<br>";
} else {
    echo "Saldo insuficiente para extraer $extraccion.<br>";
}

echo "<br>Saldo final: $saldo";