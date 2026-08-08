<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

// Halaman Auth (View)
$routes->get('/', 'PageController::login');
$routes->get('login', 'PageController::login');
$routes->get('register', 'PageController::register');
$routes->get('dashboard', 'PageController::dashboard');
$routes->get('tasks', 'PageController::tasks');
$routes->get('profile', 'PageController::profile');

// API Routes
$routes->group('api', function ($routes) {

    // Auth routes
    $routes->group('auth', function ($routes) {
        $routes->post('register', 'AuthController::register');
        $routes->post('login', 'AuthController::login');

        $routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);
        $routes->get('me', 'AuthController::me', ['filter' => 'auth']);
        $routes->put('update', 'AuthController::updateProfile', ['filter' => 'auth']);
        $routes->delete('me', 'AuthController::deleteAccount');
    });

    // Task routes 
    $routes->group('tasks', ['filter' => 'auth'], function ($routes) {
        // CRUD Task
        $routes->post('', 'TaskController::create');
        $routes->get('', 'TaskController::index');
        $routes->get('(:num)', 'TaskController::show/$1');
        $routes->get('pending', 'TaskController::pending');
        $routes->get('progress', 'TaskController::progress');
        $routes->get('done', 'TaskController::done');
        $routes->get('prioritas', 'TaskController::prioritas');
        $routes->get('nonprioritas', 'TaskController::nonprioritas');
        $routes->put('(:num)', 'TaskController::update/$1');
        $routes->delete('(:num)', 'TaskController::delete/$1');

        // Workflow Status
        $routes->put('(:num)/start', 'TaskController::start/$1');
        $routes->put('(:num)/complete', 'TaskController::complete/$1');
    });

    $routes->put('profile', 'Api\ProfileController::update');
    $routes->delete('profile', 'Api\ProfileController::delete');
});
