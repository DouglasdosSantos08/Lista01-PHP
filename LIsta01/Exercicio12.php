<?php

do {

echo ("Digite um Número (se quiser sair digite 0) \n");
$num = readline();

if ($num != 0) {
    echo ("Você digitou $num \n");
}elseif ($num == 0) {
    echo ("Você escolheu sair, fechando programa..... \n");
}
   
} while ($num != 0);

