<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;

class Prueba extends BaseController
{
    public function index()
    {
        $client = Services::curlrequest();

        // -------------------------------------------------------------
        // PASO 1: Obtener la IP Pública Real (Automáticamente)
        // -------------------------------------------------------------
        // Como estamos en localhost, getIPAddress() daría 127.0.0.1.
        // En su lugar, preguntamos a un servicio externo "cómo nos ve internet".

        try {
            // Hacemos una petición rápida a ipify para obtener solo la IP en texto
            $responseIP = $client->get('https://api.ipify.org');
            $ipPublica = $responseIP->getBody(); // Esto devuelve ej: "201.168.178.37"
        } catch (\Exception $e) {
            // Si falla ipify, usamos la local por defecto (fallback)
            $ipPublica = $this->request->getIPAddress();
        }

        // -------------------------------------------------------------
        // PASO 2: Geolocalizar esa IP (Consumo del Servicio Principal)
        // -------------------------------------------------------------
        $url = "https://ipapi.co/{$ipPublica}/json/";

        $data = [];

        try {
            $response = $client->get($url, [
                'headers' => ['User-Agent' => 'CodeIgniter4-App']
            ]);

            $body = $response->getBody();
            $datosAPI = json_decode($body);

            if (isset($datosAPI->error)) {
                $data['error'] = "Error API: " . $datosAPI->reason;
            } else {
                $data['resultado'] = $datosAPI;
            }

        } catch (\Exception $e) {
            $data['error'] = "Error de conexión: " . $e->getMessage();
        }

        // Retornamos JSON para que se vea como una API profesional
        return $this->response->setJSON($data);

        // Retornamos la VISTA enviándole los datos (MVC Correcto)
        //return view('prueba', $data);
    }
}