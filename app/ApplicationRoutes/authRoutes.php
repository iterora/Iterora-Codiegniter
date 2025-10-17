<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->post('login', 'LoginAuthentication::login',['filter'=>'authentication']);
$routes->get('login', 'LoginAuthentication::login');
$routes->get('/tes', 'Home::index',['filter'=>'authorization:ROLE_ADMIN,ROLE_USER']);