<?php

$numeros = [1, 2, 5, 8, 11, 14, 17, 20, 23, 26];

echo "Números pares encontrados: \n";

foreach ($numeros as $numero) {
    
    if ($numero % 2 == 0) {
        echo $numero . " ";
    }
}
