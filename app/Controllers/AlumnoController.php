<?php

namespace App\Controllers;

use App\Services\AlumnoService;
use CodeIgniter\API\ResponseTrait;

class AlumnoController extends BaseController
{
    use ResponseTrait;

    protected $alumnoService;

    public function __construct()
    {
        $this->alumnoService = new AlumnoService();
    }

    public function index()
    {
        return $this->respond($this->alumnoService->listarTodos());
    }

    public function name()
    {
        return $this->respond($this->alumnoService->obtenerColumna('nombre'));
    }
    public function ap()
    {
        return $this->respond($this->alumnoService->obtenerColumna('apellido_paterno'));
    }

    public function am()
    {
        return $this->respond($this->alumnoService->obtenerColumna('apellido_materno'));
    }
    public function Azyel()
    {
        return $this->respond($this->alumnoService->obtenerColumna('nombre'));
    }
}