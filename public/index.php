<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\EstudianteController;
use App\Controllers\EnvioController;
use App\Controllers\CalculadoraController;
use App\Controllers\PdfController;
use App\Controllers\MailController; 

$page = $_GET['page'] ?? 'home';

if ($page === 'estudiantes') {

    $controller = new EstudianteController();
    $controller->mostrar();

} elseif ($page === 'envios') {

    $controller = new EnvioController();
    $controller->mostrar();

} elseif ($page === 'calculadora') {

    $controller = new CalculadoraController();
    $controller->mostrar();

} elseif ($page === 'pdf') {

    $controller = new PdfController();
    $controller->generar();

} elseif ($page === 'correo') {   

    $controller = new MailController();
    $controller->enviar();

} else {

    $controller = new HomeController();
    $controller->index();
}