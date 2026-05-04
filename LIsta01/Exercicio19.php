<?php
$nomes = ["Ana", "Bruno", "Carla", "Diego", "Elena"];
$encontrado = false;
$nomeProcurado = "Carla";

echo ("Qual nome está procurando?");
$nomeProcurado = readline();



foreach ($nomes as $nome) {
    if ($nome == $nomeProcurado) {
        $encontrado = true;
        break;
    }
}

if ($encontrado) {
    echo "O nome $nomeProcurado está na lista!";
} else {
    echo "O nome $nomeProcurado não foi encontrado.";
}
