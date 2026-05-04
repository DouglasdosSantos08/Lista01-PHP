<?php
$vetor = [10, 5, 8, 20, 15];


$maior = $vetor[0];


foreach ($vetor as $numero) {

    if ($numero > $maior) {
        $maior = $numero;
    }
}

echo "O maior número encontrado é: " . $maior;
