<?php
$notas = [];
$nota = 0;

echo "Digite as notas (ou -1 para encerrar):\n";


while (true) {
    $entrada = (float)readline("Nota: ");
    
    if ($entrada == -1) {
        break;
    }
    
    $notas[] = $entrada; 
}


if (count($notas) > 0) {
    $soma = array_sum($notas);
    $media = $soma / count($notas);
    
    echo "\nTotal de notas: " . count($notas);
    echo "\nMédia das notas: " . number_format($media, 2);
} else {
    echo "Nenhuma nota foi registrada.";
}
