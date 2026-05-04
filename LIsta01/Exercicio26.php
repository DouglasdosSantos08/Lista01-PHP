<?php
$numeros = [10, 15, 22, 37, 40, 51, 63];

echo "Números ímpares encontrados: \n";

foreach ($numeros as $numero) {
   
    if ($numero % 2 != 0) {
        echo $numero . " ";
    }
}
