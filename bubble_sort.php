<?php
declare(strict_types=1);

/**
 * Problema de Ordenar Lista con Bubble Sort:
 * Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort.
 * La lista puede contener duplicados y valores negativos. Asegúrate de manejar estos casos y muestra la lista antes 
 * y después de aplicar el algoritmo.
 */
function bubbleSortDesc(array $arr): array {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                [$arr[$j], $arr[$j + 1]] = [$arr[$j + 1], $arr[$j]]; // swap
            }
        }
    }
    return $arr;
}
//funcion para imprimir el arreglo recibe dos parametros
function out(string $label, array $data): void {
   
        // Impresion texto plano
        echo $label . PHP_EOL;
        echo '[' . implode(', ', $data) . ']' . PHP_EOL . PHP_EOL;
        }

// Ejemplo de uso con arreglo de numeros desordenados
$numeros = [5, -2, 33, 9, 1, 5, -10, 0,-9];
$ordenada = bubbleSortDesc($numeros);

    out('Lista original: ', $numeros);
    echo '<br>';
    out('Lista ordenada (descendente): ', $ordenada);

   /*  RESULTADO:
Lista original: [5, -2, 33, 9, 1, 5, -10, 0, -9]
Lista ordenada (descendente): [33, 9, 5, 5, 1, 0, -2, -9, -10] */