<?php

namespace App\Controllers;

use App\Services\Calculadora;

class CalculadoraController
{
    public function mostrar()
{
    $calculadora = new Calculadora();

    $suma = $resta = $multiplicacion = $division = null;

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];

        $suma = $calculadora->sumar($num1, $num2);
        $resta = $calculadora->restar($num1, $num2);
        $multiplicacion = $calculadora->multiplicar($num1, $num2);

        try {
            $division = $calculadora->dividir($num1, $num2);
        } catch (\Exception $e) {
            $division = $e->getMessage();
        }
    }

    $vista = __DIR__ . '/../views/resultados.php';
    require __DIR__ . '/../views/layout.php';
}
}