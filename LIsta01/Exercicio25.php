<?php
$nomes = ["Alice", "Bruno", "Amanda", "Carlos", "arthur", "Beatriz"];

echo "Nomes que começam com 'A':\n";

foreach ($nomes as $nome) {

    if (stripos($nome, 'A') === 0) {
        echo $nome . "\n";
    }
}
