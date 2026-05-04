<?php

echo ("Digite um Número: \n");
$num = readline();

if ($num > 0) {
    echo ("seu número é positivo \n");
}elseif($num < 0) {
    echo ("seu número é negativo \n");
}