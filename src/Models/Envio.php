<?php

namespace App\Models;

class Envio
{
    public $id;
    public $ciudad;
    public $transportista;
    public $peso;
    public $costoPorKilo;
    public $estado;

    public function __construct($id, $ciudad, $transportista, $peso, $costoPorKilo, $estado)
    {
        $this->id = $id;
        $this->ciudad = $ciudad;
        $this->transportista = $transportista;
        $this->peso = $peso;
        $this->costoPorKilo = $costoPorKilo;
        $this->estado = $estado;
    }
}