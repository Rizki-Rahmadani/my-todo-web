<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth\AuthController::index');
$routes->post('auth/login', 'Auth\AuthController::login');
$routes->get('auth/logout', 'Auth\AuthController::logout');


$routes->group('', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->resource('home', ['controller' => 'Home\HomeController']);
    $routes->get('home', 'Home\HomeController::index');

    $routes->post('getTodoPendingProgress', 'Todo\TodoController::getTodoPendingProgress');
    $routes->post('getTodoDone', 'Todo\TodoController::getTodoDone');
    $routes->get('todo/progress/(:any)', 'Todo\TodoController::updateProgress/$1');
    $routes->get('todo/done/(:any)', 'Todo\TodoController::updateDone/$1');
    $routes->resource('todo', ['controller' => 'Todo\TodoController']);

    $routes->resource('users', ['controller' => 'Users\UsersController']);
    $routes->post('getUsers', 'Users\UsersController::getUsers');
    $routes->post('store', 'Users\UsersController::store');
});
