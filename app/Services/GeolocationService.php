<?php

namespace App\Services;

use Config\Services;

class GeolocationService
{
    /**
     * Fetch geolocation data for a specific IP address using ipapi.co
     *
     * @param string $ip
     * @return array
     * @throws \Exception
     */
    public function getInfoByIp(string $ip): array
    {
        $client = Services::curlrequest();
        $url = "https://ipapi.co/{$ip}/json/";

        try {
            $response = $client->get(
                $url,
                [
                    'headers' => [
                        'User-Agent' => 'CodeIgniter4-App'
                    ],
                    'timeout' => 5 // Good practice to have timeout
                ]
            );

            $body = $response->getBody();
            $datos = json_decode($body);

            // Check if API returned an error (ipapi sends 200 OK even on error sometimes, but with 'error' field)
            if (isset($datos->error) && $datos->error) {
                // If reason is present use it, otherwise generic error
                $reason = $datos->reason ?? 'Unknown API Error';
                throw new \Exception($reason);
            }

            return [
                'ip' => $ip,
                'city' => $datos->city ?? 'N/A',
                'region' => $datos->region ?? 'N/A', // Added region
                'country' => $datos->country_name ?? $datos->country ?? 'N/A', // ipapi uses country_name usually
                'latitude' => $datos->latitude ?? 0,
                'longitude' => $datos->longitude ?? 0,
                'org' => $datos->org ?? 'N/A',
                'isp' => $datos->isp ?? 'N/A', // Added ISP
                'timezone' => $datos->timezone ?? 'N/A', // Added Timezone
            ];
        } catch (\Exception $e) {
            // Re-throw to let controller handle the error message structure
            throw $e;
        }
    }
}
