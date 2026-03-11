<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', function($routes) {
    $routes->get('questions', 'ScreeningController::getQuestions');
    $routes->post('submit', 'ScreeningController::submit');
    $routes->options('(:any)', function() {
        $response = response();
        $response->setStatusCode(200);
        $response->setHeader("Access-Control-Allow-Origin", "*");
        $response->setHeader("Access-Control-Allow-Headers", "Content-Type, Authorization, X-Requested-With, Accept");
        $response->setHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS, PUT, DELETE");
        $response->setHeader("Access-Control-Allow-Credentials", "true");
        return $response;
    });
});
