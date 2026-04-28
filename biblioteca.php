<?php
namespace matematica;

function somar($a, $b, $c){
    return $a + $b + $c;
}
function subitrair($a, $b){
    return $a - $b;
}

function dividir ($a, $b){
    return $a / $b;
}

function multiplicar ($a, $b){
    return $a * $b;
}


    namespace texto;{
        function concaternar($nome, $sobrenome){
            return $nome  ." ". $sobrenome;
        }
}

namespace logica;{
    function verificaidade($idade){
        if ($idade >= 18){
            return "maior de idade";
        }
        else{
            return "menor de idade";
        }
    }   
}

function verificaexercito($sexo, $idade){
    if($idade >= 18 && $sexo == "masculino"){
        return "voce esta apto a servir oa exercito";
    }
    else{
        return "voce nao cumpre os requisitos";
    }
}
?> 