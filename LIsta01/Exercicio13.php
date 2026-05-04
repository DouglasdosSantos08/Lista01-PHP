<?php
$numeroSecreto = rand(1, 10);
$acertou = false;


echo "Bem-vindo ao jogo de adivinhação!\n";
echo "Tente adivinhar o número entre 1 e 10.\n";



do {
    
    $palpite = (int)readline("Qual o seu palpite? \n");

    if ($palpite == $numeroSecreto) {
        echo "Parabéns! Você acertou. O número era $numeroSecreto.\n";
        $acertou = true; 
    } else {
        echo "Errado! Tente novamente.\n";
    }

} while (!$acertou); 
