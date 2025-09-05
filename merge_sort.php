<?php
declare(strict_types=1);

/**
 * Problema de Ordenar Lista con Merge Sort:
 * Implementa una función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort.
 *  Muestra la lista antes y después de aplicar el algoritmo.
 */

//funcion para dividir recursivamente
function mergeSort(array $arr): array {
    if (count($arr) <= 1) {
        return $arr;
    }
    $middle = intdiv(count($arr), 2);
    $left = mergeSort(array_slice($arr, 0, $middle));
    $right = mergeSort(array_slice($arr, $middle));

    return merge($left, $right);
}
//fusion de los sub arreglos ordenados
function merge(array $left, array $right): array {
    $result = [];
    $i = $j = 0;
//ejecutamos el bucle meintras tengas elementos por procesar
    while ($i < count($left) && $j < count($right)) {
        if (strcasecmp($left[$i], $right[$j]) <= 0) {
            $result[] = $left[$i];
            $i++;
        } else {
            $result[] = $right[$j];
            $j++;
        }
    }
    //concatenamos el arreglo final
    return array_merge($result, array_slice($left, $i), array_slice($right, $j));
}

// Ejemplo de uso
$palabras = ["pera", "manzana", "uva", "banana", "aguacate", "fresa"];
echo "Lista original:\n";
echo implode(", ", $palabras) . "<br>";

$ordenada = mergeSort($palabras);
echo "Lista ordenada (alfabéticamente):\n";
echo implode(", ", $ordenada) . "\n";

   /*  RESULTADO:
Lista original: pera, manzana, uva, banana, aguacate, fresa
Lista ordenada (alfabéticamente): aguacate, banana, fresa, manzana, pera, uva
   */