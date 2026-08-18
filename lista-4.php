<?php

// Vetor com 5 notas
$notas = [7.5, 8.0, 6.5, 9.0, 5.5];

// Calcula a soma das notas
$soma = array_sum($notas);

// Calcula a média
$media = $soma / count($notas);

// Encontra a maior e a menor nota
$maior = max($notas);
$menor = min($notas);

// Exibe os resultados
echo "Notas da turma: " . implode(", ", $notas) . "<br>";
echo "Média da turma: " . number_format($media, 2, ',', '.') . "<br>";
echo "Maior nota: " . $maior . "<br>";
echo "Menor nota: " . $menor . "<br>";

?>
