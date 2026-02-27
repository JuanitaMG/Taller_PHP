<?php

namespace App\Controllers;

use App\Models\Envio;

class EnvioController
{
    private $envios = [];

    public function __construct()
    {
        $this->envios = [
            new Envio(1, "Bogotá", "Juan", 10, 5000, "Entregado"),
            new Envio(2, "Medellín", "Camilo", 5, 6000, "En ruta"),
            new Envio(3, "Bogotá", "Faver", 8, 5000, "Entregado"),
            new Envio(4, "Cali", "María", 12, 5500, "Entregado"),
            new Envio(5, "Medellín", "Juanita", 7, 5000, "Cancelado")
        ];
    }

    public function costoTotalEntregados()
    {
        $total = 0;

        foreach ($this->envios as $envio) {
            if ($envio->estado === "Entregado") {
                $total += $envio->peso * $envio->costoPorKilo;
            }
        }

        return $total;
    }

    public function ciudadMayorPeso()
    {
        $pesos = [];

        foreach ($this->envios as $envio) {
            if (!isset($pesos[$envio->ciudad])) {
                $pesos[$envio->ciudad] = 0;
            }
            $pesos[$envio->ciudad] += $envio->peso;
        }

        return array_search(max($pesos), $pesos);
    }

    public function mejorTransportista()
    {
        $conteo = [];

        foreach ($this->envios as $envio) {
            if ($envio->estado === "Entregado") {
                if (!isset($conteo[$envio->transportista])) {
                    $conteo[$envio->transportista] = 0;
                }
                $conteo[$envio->transportista]++;
            }
        }

        return array_search(max($conteo), $conteo);
    }

    public function mostrar()
    {
        $total = $this->costoTotalEntregados();
        $ciudad = $this->ciudadMayorPeso();
        $transportista = $this->mejorTransportista();

        $vista = __DIR__ . '/../views/envios.php';
        require __DIR__ . '/../views/layout.php';
    }
}