<?php
$vetor = [2, 4, 6, 8, 10];
$soma = 0;

foreach ($vetor as $numero) {
    $soma += $numero;
}

echo "A soma de todos os elementos é: " . $soma;
