<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/apage', 'Home::about');
$routes->get('/cpage', 'Home::contact');
$routes->get('/hpage', 'Home::home');

$routes->get('/index', 'Admin::index');