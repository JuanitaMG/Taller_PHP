<?php

$nombre = "Juanita";
$apellido = "Martinez";
echo 'Hola, mi nombre es $nombre $apellido'; // Concatenación de variables

$arreglo = ['Juanita', 'Martinez',
 3, 7.4, true, 'Hola', // Arreglo con diferentes tipos de datos
"$nombre $apellido"
];

var_dump($arreglo);
echo "<br>";