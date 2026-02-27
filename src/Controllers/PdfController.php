<?php

namespace App\Controllers;

use Dompdf\Dompdf;
use App\Controllers\EstudianteController;
use App\Controllers\EnvioController;
use App\Services\Calculadora;

class PdfController
{
    public function generar()
    {
        $tipo = $_POST['tipo'] ?? '';
        $html = '';

        switch ($tipo) {

            case 'estudiantes':

                $controller = new EstudianteController();
                $promedios = $controller->promedioPorCarrera();
                $dificil = $controller->carreraMasDificil();
                $superiores = $controller->superioresAlPromedio();

                $html .= "<h1>Reporte Académico</h1>";
                $html .= "<h2>Promedios por Carrera</h2>";

                foreach ($promedios as $carrera => $promedio) {
                    $html .= "<p><strong>$carrera:</strong> " . number_format($promedio, 2) . "</p>";
                }

                $html .= "<h3>Carrera más difícil: $dificil</h3>";
                $html .= "<h3>Estudiantes superiores al promedio:</h3>";

                foreach ($superiores as $nombre) {
                    $html .= "<p>$nombre</p>";
                }

                break;

            case 'envios':

                $controller = new EnvioController();
                $total = $controller->costoTotalEntregados();
                $ciudad = $controller->ciudadMayorPeso();
                $transportista = $controller->mejorTransportista();

                $html .= "<h1>Reporte de Envíos</h1>";
                $html .= "<p><strong>Costo total entregados:</strong> $total</p>";
                $html .= "<p><strong>Ciudad con mayor peso:</strong> $ciudad</p>";
                $html .= "<p><strong>Transportista más exitoso:</strong> $transportista</p>";

                break;

            case 'calculadora':

                $num1 = $_POST['num1'] ?? 0;
                $num2 = $_POST['num2'] ?? 0;

                $calculadora = new Calculadora();

                $suma = $calculadora->sumar($num1, $num2);
                $resta = $calculadora->restar($num1, $num2);
                $multiplicacion = $calculadora->multiplicar($num1, $num2);
                $division = $calculadora->dividir($num1, $num2);

                $html .= "<h1>Reporte Calculadora</h1>";
                $html .= "<p><strong>Número 1:</strong> $num1</p>";
                $html .= "<p><strong>Número 2:</strong> $num2</p>";
                $html .= "<hr>";
                $html .= "<p>Suma: $suma</p>";
                $html .= "<p>Resta: $resta</p>";
                $html .= "<p>Multiplicación: $multiplicacion</p>";
                $html .= "<p>División: $division</p>";

                break;

            default:
                $html = "<h1>Error: Tipo de reporte no válido</h1>";
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();
        $dompdf->stream("reporte.pdf", ["Attachment" => true]);
    }
}