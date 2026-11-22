<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('evento', 'Home::evento');
$routes->get('programacao', 'Home::programacao');
$routes->get('submissao', 'Home::submissao');
$routes->get('contato', 'Home::contato');
