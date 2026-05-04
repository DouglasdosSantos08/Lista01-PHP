<?php

$numeros = [];

for ($i=1; $i < 6; $i++) { 

echo ("Digite o $i número \n");
$numeros[] = readline();
}


$soma = array_sum($numeros);


$maior = max($numeros);
$menor = min($numeros);

echo "\n--- Resultados ---\n";
echo "Soma total: $soma\n";
echo "Maior valor: $maior\n";
echo "Menor valor: $menor\n";

