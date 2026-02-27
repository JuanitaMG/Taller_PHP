<?php

namespace App\Models;

class Estudiante
{
    public string $nombre;
    public float $calificacion;
    public string $carrera;

    public function __construct($nombre, $calificacion, $carrera)
    {
        $this->nombre = $nombre;
        $this->calificacion = $calificacion;
        $this->carrera = $carrera;
    }
}