<?php

$notas = [7.5, 8.0, 6.5, 9.0, 10, 5.5];

$soma = 0;
$quantidade = 0;


foreach ($notas as $nota) {
    $soma += $nota;
    $quantidade++; 
}


$media = $soma / $quantidade;


echo "A média da turma é: " . number_format($media, 1);
