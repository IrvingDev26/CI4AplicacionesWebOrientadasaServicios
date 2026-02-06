<?php
namespace App\Controllers;
use CodeIgniter\API\ResponseTrait;
class VehiculoController extends BaseController
{
    use ResponseTrait;
    // GET: Obtiene todos los registros
    public function index()
    {
        return $this->response->setJSON([
            'status' => 200,
            'data'   => ['Toyota', 'Ford', 'Mazda']
        ]);
    }
    // GET: Devuelve la VISTA (HTML) para crear
    public function create()
    {
        echo "Aquí iría el formulario HTML para crear un vehículo";
    }
    // POST: Recibe los datos y guarda
    public function store()
    {
        return $this->response->setJSON([
            'status'  => 201,
            'message' => '¡Éxito! Vehículo guardado correctamente.'
        ]);
    }
    // GET: Obtiene el registro por ID para editar
    public function edit($id = null)
    {
        echo "Formulario para editar el vehículo ID: " . $id;
    }
    // PUT/POST: Actualiza el registro
    public function update($id = null)
    {
        return $this->response->setJSON([
            'status'  => 200,
            'message' => "El vehículo $id ha sido actualizado."
        ]);
    }
    // DELETE: Elimina el registro
    public function delete($id = null)
    {
        return $this->response->setJSON([
            'status'  => 200,
            'message' => "El vehículo $id fue eliminado."
        ]);
    }
}