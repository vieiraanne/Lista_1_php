<?php

function calcularIMC($peso, $altura)
{
    // Calcula o IMC
    $imc = $peso / ($altura * $altura);

    // Classifica o IMC
    if ($imc < 18.5) {
        $classificacao = "Abaixo do peso";
    } elseif ($imc < 25) {
        $classificacao = "Peso normal";
    } elseif ($imc < 30) {
        $classificacao = "Sobrepeso";
    } else {
        $classificacao = "Obesidade";
    }

    return [
        "imc" => $imc,
        "classificacao" => $classificacao
    ];
}

// Exemplo
$peso = 70;
$altura = 1.75;

$resultado = calcularIMC($peso, $altura);

echo "Peso: " . $peso . " kg<br>";
echo "Altura: " . $altura . " m<br>";
echo "IMC: " . number_format($resultado["imc"], 2, ',', '.') . "<br>";
echo "Classificação: " . $resultado["classificacao"];

?>
