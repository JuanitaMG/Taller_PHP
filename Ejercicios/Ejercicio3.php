<?php

$valores = [23, 54, 32, 67, 34, 78, 98, 56, 21, 34, 57, 92, 12, 5, 61];

sort($valores);
$min = array_slice($valores, 0, 3);
echo "Min:   ";
foreach ($min as $valor) {
    echo $valor . " ";
}


$max = array_slice($valores, -3, 3);
echo "<br>Max:   ";
foreach ($max as $valor) {
    echo $valor . " ";
}