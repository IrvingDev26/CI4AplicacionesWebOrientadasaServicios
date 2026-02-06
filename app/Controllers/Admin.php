<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function dashboardForm()
    {
        // Simulación: Establecemos el rol en la sesión para probar
        // En la vida real, esto se hace en el Login, no aquí.
        session()->set('role', 'admin');

        echo "DashboardAdmin - Bienvenido, tienes acceso.";
    }
}