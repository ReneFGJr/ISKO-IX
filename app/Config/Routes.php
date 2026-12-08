<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('evento', 'Home::evento');
$routes->get('programacao', 'Home::programacaoAgenda');
$routes->get('programacao/geral', 'Home::programacaoGeral');
$routes->get('programacao/agenda', 'Home::programacaoAgenda');
$routes->get('submissao', 'Home::submissao');
$routes->get('inscricoes', 'Home::inscricoes');
$routes->get('noticias', static fn () => redirect()->to(site_url('/') . '#noticias', 301));
$routes->get('noticias/(:segment)', 'Home::noticia/$1');
$routes->get('contato', 'Home::contato');
$routes->post('contato/enviar', 'Home::enviarContato', ['filter' => 'csrf']);
