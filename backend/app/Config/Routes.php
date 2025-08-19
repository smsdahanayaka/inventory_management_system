<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

// Auth module routes
$routes->group('api', ['namespace' => 'App\Modules\Auth\Controllers'], function ($routes) {
    $routes->post('auth/register', 'AuthController::register');
    $routes->post('auth/login', 'AuthController::login');
    $routes->get('auth/me', 'AuthController::me', ['filter' => 'jwtAuth']);
    $routes->post('auth/logout', 'AuthController::logout', ['filter' => 'jwtAuth']);
});

$routes->options('(:any)', function () {
    return service('response')
        ->setStatusCode(200)
        ->setHeader('Access-Control-Allow-Origin', '*')
        ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
        ->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
});

// // Booking module routes
// $routes->group('api/booking', ['namespace' => 'App\Modules\Booking\Controllers'], function ($routes) {
//     $routes->get('list', 'BookingController::list');
//     $routes->post('create', 'BookingController::create');
//     // other Booking routes...
// });