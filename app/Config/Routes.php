<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Companion::index');
$routes->get('menu', 'Companion::menu');
$routes->post('order/create', 'Companion::createOrder');
$routes->get('status', 'Companion::statusLookup');
$routes->get('status/(:segment)', 'Companion::status/$1');
$routes->post('feedback/submit', 'Companion::submitFeedback');

$routes->get('barista', 'Barista::index');
$routes->post('barista/update/(:segment)', 'Barista::updateStatus/$1');
$routes->post('barista/quick-order', 'Barista::createQuickOrder');

$routes->get('dashboard', 'Dashboard::index');
$routes->post('dashboard/recap', 'Dashboard::saveRecap');
$routes->post('dashboard/sync/(:num)', 'Dashboard::toggleSync/$1');
$routes->get('dashboard/export-csv', 'Dashboard::exportCsv');
$routes->post('dashboard/reset-demo', 'Dashboard::resetDemo');

// JSON endpoints untuk polling live status & antrean barista
$routes->get('api/order/(:segment)', 'Companion::apiOrderStatus/$1');
$routes->get('api/barista/queue', 'Barista::apiQueue');
