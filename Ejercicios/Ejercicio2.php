<?php

$paises = [
    "México" => ["Monterrey", "Querétaro", "Guadalajara"],
    "Colombia" => ["Bogotá", "Cartagena", "Medellín"],
    "Argentina" => ["Buenos Aires", "Córdoba", "Rosario"],
    "España" => ["Madrid", "Barcelona", "Sevilla"],
    "Perú" => ["Lima", "Cusco", "Arequipa"]
];

foreach ($paises as $pais => $ciudades) {

    echo $pais . ": ";

    foreach ($ciudades as $ciudad) {
        echo $ciudad . " ";
    }

    echo "<br>";
}

?>
