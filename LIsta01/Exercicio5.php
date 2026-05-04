<?php

echo ("Qual a sua nota para este APP?");
$usuario = readline();

if ($usuario >= 7) {
    echo ("A sua nota foi aprovada");

}elseif($usuario < 7) {
echo ("A sua nota foi reprovada");
}