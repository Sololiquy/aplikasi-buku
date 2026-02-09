<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/login', 'Login::index');
$routes->post('/login', 'Login::auth');
$routes->post('/logout', 'Login::logout');

$routes->get('/register', 'Register::index');
$routes->post('/register', 'Register::store');
