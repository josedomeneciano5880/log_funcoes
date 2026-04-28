<?php

namespace conversor;{

    function dolarParaReal($dolar, $real, $conv){
        return $conv = $real * $dolar;
    }

    function euroParaReal($euro, $real, $conv){
        return $conv = $euro * $real;
    }

    function pesoParaReal($peso, $real, $conv){
        return  $conv = $peso * $real;
    }

    function libraParaReal($libra, $real, $conv){
        return $conv = $libra * $real;
    }

    function ieneParaReal($iene, $real, $conv){
        return $conv = $iene * $real;
    }
}

namespace geometria;{

    function areaQuadrado($lado){
        return $lado * $lado;
    }


    function areaRetangulo($base, $altura){
        return $base * $altura;
    }


    function areaTriangulo($base, $altura){
        return ($base * $altura) / 2;
    }


    function areaCirculo($raio){
        return 3.14 * ($raio * $raio);
    }


    function areaTrapezio($baseMaior, $baseMenor, $altura){
        return ($baseMaior + $baseMenor) * $altura / 2;
    }
}

namespace saude {
    function calcularImc($peso, $altura) {
        return $peso / ($altura ** 2);
    }

    function valorIdealAgua($peso) {
        return $peso * 0.035; 
    }

    function frequenciaCardiacaMaxima($idade) {
        return 220 - $idade;
    }

    function converterLibrasParaQuilo($libras) {
        return $libras * 0.453592;
    }
    
    function calcularCaloriasBasais($peso, $altura, $idade, $sexo) {
        $sexo = strtoupper($sexo);
        if ($sexo = "H") {
            return 66.5 + (13.75 * $peso) + (5.003 * ($altura * 100)) - (6.75 * $idade);
        } else {
            return 655.1 + (9.563 * $peso) + (1.850 * ($altura * 100)) - (4.676 * $idade);
        }
    }
}