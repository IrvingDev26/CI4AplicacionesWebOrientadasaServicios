<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AuthFilter implements FilterInterface
{
    /**
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return RequestInterface|ResponseInterface|string|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // En CI 4.6+ es buena práctica tipar o validar la existencia del header
        $header = $request->header('X-API-KEY');
        $apiKey = $header ? $header->getValue() : null;

        // Simulamos la validación (esto vendría de tu .env o base de datos)
        $validKey = getenv('API_SECRET_KEY') ?: 'seleccion-2026-secret';

        if ($apiKey !== $validKey) {
            // Retornamos directamente un objeto Response para detener la ejecución
            return Services::response()
                ->setJSON([
                    'status' => 401,
                    'error'  => 'Unauthorized',
                    'messages' => [
                        'error' => 'Acceso denegado. API Key inválida.'
                    ]
                ])
                ->setStatusCode(401);
        }

        // Si todo está bien, no retornamos nada y el flujo continúa.
    }

    /**
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return ResponseInterface|void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Lógica posterior (ej. Logs de auditoría)
    }
}