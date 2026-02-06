<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
class VehiculoFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Si no tiene permiso de 'conductor', lo sacamos
        $esConductor = true;
        if (!$esConductor) {
            return service('response')->setJSON([
                'error' => 'Acceso Denegado: No tienes licencia.'
            ])->setStatusCode(403);
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {

    }
}