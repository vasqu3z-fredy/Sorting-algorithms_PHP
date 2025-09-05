<?php
declare(strict_types=1);

/**
 * Problema de Ordenar Lista con Insertion Sort:
 * Crea un script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort. 
 * Muestra la lista antes y después de aplicar el algoritmo.
 */

function insertionSort(array $arr): array {
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;
    //buscamos la posicion correcta y se compara sin importar mayúsculas o minúsculas
        while ($j >= 0 && strcasecmp($arr[$j], $key) > 0) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
    }
    return $arr;//se retorna un arreglo ordenado
}

// Ejemplo de uso con arreglo de nombres desordenados
$nombres = ["Carlos", "rosa", "Pedro", "beatriz", "Daniel", "Alexandra", "Mónica"];
echo ("Lista original: ". implode (", ", $nombres) . "<br>");

$ordenada = insertionSort($nombres);
echo ("Lista ordenada (alfabéticamente): " . implode(", ", $ordenada));


   /*  RESULTADO:
Lista original: Carlos, rosa, Pedro, beatriz, Daniel, Alexandra, Mónica
Lista ordenada (alfabéticamente): Alexandra, beatriz, Carlos, Daniel, Mónica, Pedro, rosa
   */