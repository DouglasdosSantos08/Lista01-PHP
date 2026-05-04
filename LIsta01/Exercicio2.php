<?php

echo ("digite a sua idade \n");
$idade = readline();

if($idade >= 18) {
    echo ("você é de maior \n");

}elseif ($idade < 18) {
    echo ("você é de menor \n");
}