<?php

namespace App\Controllers;

use App\Models\Estudiante;

class EstudianteController
{
    private array $estudiantes;

    public function __construct()
    {
        $this->estudiantes = [
            new Estudiante("Juanita", 4.5, "Ingeniería"),
            new Estudiante("Carlos", 3.0, "Ingeniería"),
            new Estudiante("Laura", 4.8, "Derecho"),
            new Estudiante("Mateo", 2.9, "Derecho"),
            new Estudiante("Ana", 3.9, "Medicina")
        ];
    }

    public function promedioPorCarrera()
    {
        $promedios = [];

        foreach ($this->estudiantes as $est) {
            $promedios[$est->carrera][] = $est->calificacion;
        }

        foreach ($promedios as $carrera => $notas) {
            $promedios[$carrera] = array_sum($notas) / count($notas);
        }

        return $promedios;
    }

    public function carreraMasDificil()
    {
        $promedios = $this->promedioPorCarrera();
        return array_search(min($promedios), $promedios);
    }

    public function superioresAlPromedio()
    {
        $resultado = [];
        $promedios = $this->promedioPorCarrera();

        foreach ($this->estudiantes as $est) {
            if ($est->calificacion > $promedios[$est->carrera]) {
                $resultado[] = $est->nombre;
            }
        }

        return $resultado;
    }

    public function mostrar()
    {
        $promedios = $this->promedioPorCarrera();
        $carreraDificil = $this->carreraMasDificil();
        $superiores = $this->superioresAlPromedio();

        $vista = __DIR__ . '/../views/estudiantes.php';
        require __DIR__ . '/../views/layout.php';
    }
}