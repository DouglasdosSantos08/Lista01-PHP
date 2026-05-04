<?php
$numeros = [];


for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

echo "Números gerados maiores que 50:\n";


foreach ($numeros as $num) {
    if ($num > 50) {
        echo $num . " ";
    }
}
