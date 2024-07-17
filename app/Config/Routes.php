<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

//ajuste base name url
$referer = './'; //ajuste base name url

//ROUTE - AUTHENTIFICATION ET DECONNEXION
$routes->get($referer, 'Home::authentication', ['as' => 'home_authentication']);
$routes->addRedirect('home/authentication', 'home_authentication');
$routes->match(['get', 'post'], 'home', 'Home::index', ['as' => 'home_index']);
$routes->get($referer.'home/logout', 'Home::logout', ['as' => 'home_logout']);

