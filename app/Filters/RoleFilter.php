<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Si el rol en sesión NO es 'admin', bloqueamos el paso
        if (session('role') !== 'admin') {

            // En una API real devolveríamos un código 403 Forbidden
            // Pero según tu captura, el profe usó un echo para probar:
            echo "Logueate como admin";

            // Importante: detener la ejecución para que no cargue el controlador
            // return redirect()->to('/login'); // Opción alternativa
            exit();
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No necesitamos hacer nada después por ahora
    }
}