<?php

// Preço do produto
$preco = 250.00;

// Verifica se o preço é maior ou igual a R$ 200,00
if ($preco >= 200) {
    $desconto = $preco * 0.10;
    $precoFinal = $preco - $desconto;

    echo "Preço original: R$ " . number_format($preco, 2, ',', '.') . "<br>";
    echo "Desconto de 10%: R$ " . number_format($desconto, 2, ',', '.') . "<br>";
    echo "Preço final: R$ " . number_format($precoFinal, 2, ',', '.');
} else {
    echo "Preço do produto: R$ " . number_format($preco, 2, ',', '.') . "<br>";
    echo "Não foi aplicado desconto.";
}

// Cálculo do desconto

if ($preco >= 200) {
    $desconto = $preco * 0.10;
    $precoFinal = $preco - $desconto;
}
?>



