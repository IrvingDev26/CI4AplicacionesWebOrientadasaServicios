<?php

namespace App\Services;

class AlumnoService
{
    private $alumnos = [
        [
            'id' => 1,
            'nombre' => 'Azyel',
            'apellido_paterno' => 'Gonzales',
            'apellido_materno' => 'Pedraza'
        ]
    ];

    public function listarTodos()
    {
        return $this->alumnos;
    }

    public function obtenerColumna($campo)
    {
        return array_map(function($alumno) use ($campo) {
            return [$campo => $alumno[$campo]];
        }, $this->alumnos);
    }
}