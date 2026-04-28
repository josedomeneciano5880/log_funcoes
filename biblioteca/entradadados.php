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

//echo "dolar para real: ", dolarparareal(5, 5.00); "\n";
//echo "euro para real: ", europarareal(10, 5.84); "\n";
//echo "peso para real: ", pesoparareal(200, 0.0035); "\n";
//echo "libra para real: ", libraparareal(20, 6,71); "\n";
//echo "iene para real: ", ieneparareal(79, 0.031); "\n";

//echo "Quadrado: " . areaQuadrado(4) . "\n";
//echo "Retângulo: " . areaRetangulo(5, 3) . "\n";
//echo "Triângulo: " . areaTriangulo(6, 2) . "\n";
//echo "Círculo: " . areaCirculo(3) . "\n";
//echo "Trapézio: " . areaTrapezio(10, 6, 4) . "\n";

//echo  "calcular imc: ", calcularimc(75, 1.84);
//echo "valor ideal agua ", valorIdealAgua(17);
//echo "frequancia cardiaca maxima ", frequenciacardiacamaxima(18);
//echo "converter libras pra quilos: ", converterlibrasparaquilo(40);
//echo "calcular calorias basais: ", calcularcaloriasbasais(75, 17, "homem", 184);

$op = "";
$opcoes = "";

while ($opcoes != 4) {

    echo "\n===== MENU =====\n";
    echo "1 - Conversão\n";
    echo "2 - Geometria\n";
    echo "3 - Saúde\n";
    echo "4 - Sair\n";

    $opcoes = readline(">>> ");

    switch ($opcoes){
        case 1:

            echo "\n=== CONVERSÃO ===\n";
            echo "1 - Dólar para Real\n";
            echo "2 - Euro para Real\n";
            echo "3 - Peso para Real\n";
            echo "4 - Libra para Real\n";
            echo "5 - Iene para Real\n";

            $op = readline(">>> ");

            switch ($op){
                case 1:
                    $dolar = readline("Valor em dolar: ");
                    echo "Valor em real: ", dolarParaReal($dolar, 5.00, 0);
                    break;
                case 2:
                    $euro = readline("Valor em euro: ");
                    echo "Valor em real: ", euroParaReal($euro, 5.84, 0);
                    break;
                case 3:
                    $peso = readline("Valor em peso: ");
                    echo "Valor em real: ", pesoParaReal($peso, 0.0035, 0);
                    break;
                case 4:
                    $libra = readline("Valor em libra: ");
                    echo "Valor em real: ", libraParaReal($libra, 6.71, 0);
                    break;
                case 5:
                    $iene = readline("Valor em iene: ");
                    echo "Valor em real: ", ieneParaReal($iene, 0.031, 0);
                    break;
                default:
                    echo "Opção inválida!";
            }

        case 2:

            echo "\n=== GEOMETRIA ===\n";
            echo "1 - Área do quadrado\n";
            echo "2 - Área do retângulo\n";
            echo "3 - Área do triângulo\n";
            echo "4 - Área do círculo\n";
            echo "5 - Área do trapézio\n";

            $op = readline(">>> ");

            switch ($op){
                case 1:
                    $lado = readline("Valor do lado: ");
                    echo "Area do quadrado: ", areaQuadrado($lado);
                    break;
                case 2:
                    $base = readline("Valor da base: ");
                    $altura = readline("Valor da altura: ");
                    echo "Area do retangulo: ", areaRetangulo($base, $altura);
                    break;
                case 3:
                    $base = readline("Valor da base: ");
                    $altura = readline("Valor da altura: ");
                    echo "Area do triangulo: ", areaTriangulo($base, $altura);
                    break;
                case 4:
                    $raio = readline("Valor do raio: ");
                    echo "Area do circulo: ", areaCirculo($raio);
                    break;
                case 5:
                    $baseMaior = readline("Valor da base maior: ");
                    $baseMenor = readline("Valor da base menor: ");
                    $altura = readline("Valor da altura: ");
                    echo "Area do trapezio: ", areaTrapezio($baseMaior, $baseMenor, $altura);
                    break;
                default:
                    echo "Opção inválida!";
            }
            break;
        case 3:

            echo "\n=== SAÚDE ===\n";
            echo "1 - IMC\n";
            echo "2 - Água ideal\n";
            echo "3 - Frequência cardíaca\n";
            echo "4 - Libras para kg\n";
            echo "5 - Calorias basais\n";

            $op = readline(">>> ");

              switch ($op){
                case 1:
                    $peso = readline("Valor do peso: ");
                    $altura = readline("Valor da altura: ");
                    echo "Calcular IMC: ", calcularImc($peso, $altura);
                    break;
                case 2:
                    $peso = readline("Valor do peso: ");
                    echo "Valor ideal de agua: ", valorIdealAgua($peso);
                    break;
                case 3:
                    $idade = readline("Valor da idade: ");
                    echo "Frequencia cardiaca maxima: ", frequenciaCardiacaMaxima($idade);
                    break;
                case 4:
                    $libras = readline("Valor em libras: ");
                    echo "Converter libras para kilo: ", converterLibrasParaQuilo($libras);
                    break;
                case 5:
                    $peso = readline("Valor do peso: ");
                    $idade = readline("Valor da idade: ");
                    $sexo = readline("Valor do sexo (Homem ou Mulher): ");
                    $altura = readline("Valor da altura (em cm): ");
                    echo "Calcular calorias basais: ", calcularCaloriasBasais($peso, $idade, $sexo, $altura);
                    break;
                default:
                    echo "Opção inválida!";
            }
            break;
    }
    


}