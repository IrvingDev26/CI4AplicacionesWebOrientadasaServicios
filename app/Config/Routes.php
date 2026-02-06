<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==============================================================================
// ZONA PÚBLICA
// ==============================================================================

$routes->get('/', 'Home::index');
$routes->get('/prueba', 'Prueba::index');
$routes->get('/teacher', 'Teacher::index');
$routes->get('/student', 'Student::index');

// ------------------------------------------------------------------------------
// GRUPO: AUTENTICACIÓN
// ------------------------------------------------------------------------------
$routes->group('auth', function ($routes) {
    $routes->get('login', 'AuthController::login', ['as' => 'formLogin']);
    $routes->get('forget', 'AuthController::forget', ['as' => 'formForget']);
    $routes->get('register', 'AuthController::register', ['as' => 'formRegister']);

    $routes->post('login', 'AuthController::login', ['as' => 'constuctLogin']);
    $routes->post('forget', 'AuthController::forget', ['as' => 'constuctForget']);
    $routes->post('register', 'AuthController::register', ['as' => 'constructRegister']);
});


// ==============================================================================
//  INTEGRACIÓN CLASE 2: PRACTICA DE SERVICIOS Y FILTROS
// ==============================================================================

$routes->group('test-auth', function ($routes) {
    // Esta ruta llama al Auth.php de la clase (donde usas UserService)
    $routes->get('login', 'Auth::loginForm', ['as' => 'serviceLoginForm']);
    $routes->get('register', 'Auth::register');
    // Proceso de login simulado
    $routes->post('login', 'Auth::loginProcess', ['as' => 'serviceLoginProcess']);
});

// 2. Zona Admin Protegida por 'RoleFilter' (Según tu captura de Admin.php)
// IMPORTANTE: Asegúrate de haber registrado 'role' en app/Config/Filters.php
$routes->group('admin', ['filter' => 'role'], function ($routes) {
    // Solo entra aquí si session('role') == 'admin'
    $routes->get('dashboard', 'Admin::dashboardForm', ['as' => 'dashboardForm']);
});


// ==============================================================================
// ZONA PROTEGIDA API (Requiere 'api_auth')
// ==============================================================================

$routes->group('api/v1', ['namespace' => 'App\Controllers\API', 'filter' => 'api_auth'], function ($routes) {

    // --- SUB-GRUPO 1: SELECCIÓN ESPAÑOLA ---
    // Futbolistas
    $routes->group('futbolistas', function ($routes) {
        $routes->get('', 'FutbolistaController::index');
        $routes->get('(:num)', 'FutbolistaController::show/$1');
        $routes->post('', 'FutbolistaController::create');
        $routes->put('(:num)', 'FutbolistaController::update/$1');
        $routes->delete('(:num)', 'FutbolistaController::delete/$1');
    });

    // Entrenadores
    $routes->group('entrenadores', function ($routes) {
        $routes->get('', 'EntrenadorController::index');
        $routes->get('(:num)', 'EntrenadorController::show/$1');
        $routes->post('', 'EntrenadorController::create');
        $routes->put('(:num)', 'EntrenadorController::update/$1');
        $routes->delete('(:num)', 'EntrenadorController::delete/$1');
    });

    // Masajistas
    $routes->group('masajistas', function ($routes) {
        $routes->get('', 'MasajistaController::index');
        $routes->get('(:num)', 'MasajistaController::show/$1');
        $routes->post('', 'MasajistaController::create');
        $routes->put('(:num)', 'MasajistaController::update/$1');
        $routes->delete('(:num)', 'MasajistaController::delete/$1');
    });

    // --- SUB-GRUPO 2: OTROS RECURSOS ---
    $routes->get('productos', 'Productos::index');
    $routes->get('clientes', 'Clientes::list');
});


// ==============================================================================
// ZONA PROTEGIDA STAFF (Requiere 'staff')
// ==============================================================================

$routes->group('reception', ['filter' => 'staff'], function ($routes) {
    $routes->get('/', 'ReceptionController::index');
});

// ==============================================================================
// GRUPO VEHICULOS (Proyecto integrador)
// ==============================================================================

$routes->group('vehiculos', ['filter' => 'filtroVehiculo'], function ($routes) {

    // 1. Listar todos (index)
    // Verbo: GET | URL: /vehiculos
    $routes->get('', 'VehiculoController::index', ['as' => 'vehiculosList']);

    // 2. Mostrar formulario de crear (create)
    // Verbo: GET | URL: /vehiculos/new
    $routes->get('new', 'VehiculoController::create', ['as' => 'vehiculosNew']);

    // 3. Procesar el guardado (store) -> Genera JSON/Alert
    // Verbo: POST | URL: /vehiculos
    $routes->post('', 'VehiculoController::store', ['as' => 'vehiculosCreate']);

    // 4. Mostrar formulario de edición (edit)
    // Verbo: GET | URL: /vehiculos/15/edit
    $routes->get('(:num)/edit', 'VehiculoController::edit/$1', ['as' => 'vehiculosEdit']);

    // 5. Procesar la actualización (update) -> Genera JSON/Alert
    // Verbo: PUT (o POST) | URL: /vehiculos/15
    $routes->put('(:num)', 'VehiculoController::update/$1', ['as' => 'vehiculosUpdate']);

    // 6. Procesar la eliminación (delete) -> Genera JSON/Alert
    // Verbo: DELETE | URL: /vehiculos/15
    $routes->delete('(:num)', 'VehiculoController::delete/$1', ['as' => 'vehiculosDelete']);
});
// ==============================================================================
// RUTAS PARA ALUMNO (Sincronizadas con tu Controlador)
// ==============================================================================
$routes->group('alumno', function ($routes) {

    // URL: localhost/CI4/public/alumno
    $routes->get('', 'AlumnoController::index');

    // URL: localhost/CI4/public/alumno/name
    $routes->get('name', 'AlumnoController::name');

    // URL: localhost/CI4/public/alumno/ap (Cambiado de 'apellidop' a 'ap')
    $routes->get('ap', 'AlumnoController::ap');

    // URL: localhost/CI4/public/alumno/am (Cambiado de 'apellidom' a 'am')
    $routes->get('am', 'AlumnoController::am');

    $routes->get('Azyel', 'AlumnoController::Azyel');
});


$routes->group('services', function ($routes) {
    $routes->get('geolocation', 'Api::geolocation', ['as' => 'ApiGeolocationGet']);
    $routes->post('geolocation', 'Api::geolocation', ['as' => 'ApiGeolocationPost']);
});