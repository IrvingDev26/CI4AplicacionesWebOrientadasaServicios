<?php

namespace App\Controllers;

use App\Services\GeolocationService;

class Api extends BaseController
{
    protected $geolocationService;

    public function __construct()
    {
        $this->geolocationService = new GeolocationService();
    }

    public function geolocation()
    {
        if ($this->request->is('post')) {
            $ip = $this->request->getPost('infoIp');

            // Simple validation
            if (!$ip) {
                return $this->response->setJSON(['error' => 'IP is required']);
            }

            try {
                $data = $this->geolocationService->getInfoByIp($ip);
                return $this->response->setJSON($data);
            } catch (\Exception $e) {
                return $this->response->setJSON(['error' => "Error de la API: " . $e->getMessage()]);
            }
        }
        return view('apis/geolocation');
    }
}
