<?php
$numeros = [];


for ($i = 1; $i <= 5; $i++) {
    echo "Digite o {$i}º número: ";

    $input = trim(fgets(STDIN)); 
    $numeros[] = $input;
}

echo "\nExibindo em ordem inversa:\n";


$vetorInvertido = array_reverse($numeros);


foreach ($vetorInvertido as $num) {
    echo $num . " ";
}
