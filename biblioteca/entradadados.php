<?php

require_once "bibliotecaFuncoes.php";

use function conversor\dolarparareal;
use function conversor\europarareal;
use function conversor\pesoparareal;
use function conversor\libraparareal;
use function conversor\ieneparareal;

use function geometria\areaQuadrado;
use function geometria\areaRetangulo;
use function geometria\areaTriangulo;
use function geometria\areaCirculo;
use function geometria\areaTrapezio;

use function saude\calcularIMC;
use function saude\valorIdealAgua;
use function saude\frequenciaCardiacaMaxima;
use function saude\converterLibrasParaQuilo;
use function saude\calcularCaloriasBasais;

echo "dolar para real: ", dolarparareal(5, 5.00); "\n";
echo "euro para real: ", europarareal(10, 5.84); "\n";
echo "peso para real: ", pesoparareal(200, 0.0035); "\n";
echo "libra para real: ", libraparareal(20, 6,71); "\n";
echo "iene para real: ", ieneparareal(79, 0.031); "\n";

echo "Quadrado: " . areaQuadrado(4) . "\n";
echo "Retângulo: " . areaRetangulo(5, 3) . "\n";
echo "Triângulo: " . areaTriangulo(6, 2) . "\n";
echo "Círculo: " . areaCirculo(3) . "\n";
echo "Trapézio: " . areaTrapezio(10, 6, 4) . "\n";

echo  "calcular imc: ", calcularimc(75, 1.84);
echo "valor ideal agua ", valorIdealAgua(17);
echo "frequancia cardiaca maxima ", frequenciacardiacamaxima(18);
echo "converter libras pra quilos: ", converterlibrasparaquilo(40);
echo "calcular calorias basais: ", calcularcaloriasbasais(75, 17, "homem", 184);
?>