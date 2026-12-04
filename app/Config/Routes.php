<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('evento', 'Home::evento');
$routes->get('programacao', 'Home::programacao');
$routes->get('submissao', 'Home::submissao');
$routes->get('noticias', 'Home::noticias');
$routes->get('noticias/(:segment)', 'Home::noticia/$1');
$routes->get('contato', 'Home::contato');
