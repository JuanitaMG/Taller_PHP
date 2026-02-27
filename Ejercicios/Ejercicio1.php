<?php

$arreglo = [
    'keyStr1' => 'lado',
    0 => 'ledo',
    'keyStr2' => 'lido',
    1 => 'lodo',
    2 => 'ludo'
];

// Primera línea
echo ucfirst($arreglo['keyStr1']) . ", ";
echo $arreglo[0] . ", ";
echo $arreglo['keyStr2'] . ", ";
echo $arreglo[1] . ", ";
echo $arreglo[2] . ",<br>";

// Segunda línea
echo "decirlo al revés lo dudo.<br>";

// Tercera línea (al revés)
echo ucfirst($arreglo[2]) . ", ";
echo $arreglo[1] . ", ";
echo $arreglo['keyStr2'] . ", ";
echo $arreglo[0] . ", ";
echo $arreglo['keyStr1'] . ",<br>";

// Cuarta línea
echo "¡Qué trabajo me ha costado!";

?>
