<?php

require_once "biblioteca.php";

use function matematica\somar;
use function texto\concaternar;
use function logica\verificaidade;
use function logica\verificaexercito;

echo "soma: ", somar(1,1,1); "\n";
echo "nome completo: ", concaternar("josé", "renato");

echo "status: ", verificaidade(19);
echo "exercito; ", verificaexercito(19, "masculino");
?>