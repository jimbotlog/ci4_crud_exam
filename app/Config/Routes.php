<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Core Unprotected Access Routes
$routes->get('/', 'Home::index');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');
$routes->get('unauthorized', 'AuthController::unauthorized'); // Public 403 Handler

// 1. Student Routing Group Configuration
$routes->group('', ['filter' => ['auth', 'student']], function ($routes) {
    $routes->get('student/dashboard', 'ProfileController::show');
    $routes->get('profile', 'ProfileController::show');
    $routes->get('profile/edit', 'ProfileController::edit');
    $routes->post('profile/update', 'ProfileController::update');
});

// 2. Teacher Routing Group Configuration
$routes->group('', ['filter' => ['auth', 'teacher']], function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('students', 'StudentManagementController::index');
    $routes->get('students/show/(:num)', 'StudentManagementController::show/$1');
});

// 3. Admin Routing Group Configuration
$routes->group('admin', ['filter' => ['auth', 'admin']], function ($routes) {
    $routes->get('roles', 'Admin\RoleController::index');
    $routes->get('roles/create', 'Admin\RoleController::create');
    $routes->post('roles/store', 'Admin\RoleController::store');
    $routes->get('roles/edit/(:num)', 'Admin\RoleController::edit/$1');
    $routes->post('roles/update/(:num)', 'Admin\RoleController::update/$1');
    $routes->get('roles/delete/(:num)', 'Admin\RoleController::delete/$1');
    
    $routes->get('users', 'Admin\UserAdminController::index');
    $routes->post('users/assign-role/(:num)', 'Admin\UserAdminController::assignRole/$1');
});