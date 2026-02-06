<?php

namespace App\Controllers;

use App\Services\UserService;
use CodeIgniter\API\ResponseTrait; // Buena práctica para APIs

class Auth extends BaseController
{
    use ResponseTrait; // Nos ayuda a responder JSON fácilmente

    public function loginForm()
    {
        // Instanciamos el servicio
        /** @var \App\Services\UserService $service */
        $service = new UserService();

        // Consumimos el método del servicio
        $users = $service->getUsers();

        // Retornamos la respuesta en formato JSON
        return $this->response->setJSON([
            'status' => true,
            'users'  => $users,
            'group'  => 'ITI-501'
        ]);
    }

    public function register()
    {
        echo "Register";
    }

    // Función extra para procesar el login (mencionada en rutas)
    public function loginProcess()
    {
        // Aquí iría la lógica real de validar credenciales
    }
}