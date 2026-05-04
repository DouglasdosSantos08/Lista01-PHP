<?php

$numeros = [12, 55, 8, 90, 45, 60, 32, 100, 7, 51];


$contador = 0;


foreach ($numeros as $numero) {

    if ($numero > 50) {
        $contador++; 
    }
}

echo "Existem " . $contador . " números maiores que 50.";
