<?php
$nomes = ["Ana", "Bernardo", "Cris", "Alexandre", "Julia", "Guilherme"];
$nomesLongos = [];

foreach ($nomes as $nome) {
   
    if (strlen($nome) > 5) {
        $nomesLongos[] = $nome; 
    }
}

echo "Nomes com mais de 5 letras:\n";
print_r($nomesLongos);
