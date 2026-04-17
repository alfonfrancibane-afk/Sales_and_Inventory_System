<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. Public Routes ---
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('loginAuth', 'AuthController::loginAuth');
$routes->get('register', 'AuthController::register');
$routes->post('store', 'AuthController::store');
$routes->get('logout', 'AuthController::logout');

// --- 2. Admin Routes (Manual Security in Controller) ---
$routes->group('admin', function($routes) {
    
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // User Management CRUD
    $routes->group('users', function($routes) {
        $routes->get('/', 'UserController::index');             
        $routes->get('create', 'UserController::create');       
        $routes->post('store', 'UserController::store');         
        $routes->get('edit/(:num)', 'UserController::edit/$1');  
        $routes->post('update/(:num)', 'UserController::update/$1'); 
        $routes->get('delete/(:num)', 'UserController::delete/$1'); 
    });
});