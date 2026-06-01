<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Public Routes (Anyone can access these)
$routes->get('/', 'Home::index');

// Add your AuthController routes here so CodeIgniter knows they exist!
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');

// 2. Protected Profile Routes (Protected under your application context middleware)
$routes->get('profile', 'ProfileController::show');
$routes->get('profile/edit', 'ProfileController::edit');
$routes->post('profile/update', 'ProfileController::update');

$routes->get('logout', 'AuthController::logout');