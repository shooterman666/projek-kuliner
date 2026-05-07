<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tempat/(:num)', 'Home::detail/$1');
$routes->post('/tempat/review/(:num)', 'Home::addReview/$1');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');

// Admin Routes
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('approve/(:num)', 'Admin::approve/$1');
    $routes->get('reject/(:num)', 'Admin::reject/$1');
    $routes->get('places/edit/(:num)', 'Admin::editPlace/$1');
    $routes->post('places/update/(:num)', 'Admin::updatePlace/$1');
    $routes->post('places/delete/(:num)', 'Admin::deletePlace/$1');
    $routes->get('reviews', 'Admin::reviews');
    $routes->post('reviews/delete/(:num)', 'Admin::deleteReview/$1');
});

// Kontributor Routes
$routes->group('kontributor', ['filter' => 'role:kontributor'], static function ($routes) {
    $routes->get('/', 'Kontributor::index');
    $routes->get('submit', 'Kontributor::submit');
    $routes->post('submit', 'Kontributor::processSubmit');
    $routes->get('detail/(:num)', 'Kontributor::detail/$1');
    $routes->get('edit/(:num)', 'Kontributor::editPlace/$1');
    $routes->post('update/(:num)', 'Kontributor::updatePlace/$1');
    $routes->post('delete/(:num)', 'Kontributor::deletePlace/$1');
    $routes->get('reviews', 'Kontributor::reviews');
    $routes->get('reviews/edit/(:num)', 'Kontributor::editReview/$1');
    $routes->post('reviews/update/(:num)', 'Kontributor::updateReview/$1');
    $routes->post('reviews/delete/(:num)', 'Kontributor::deleteReview/$1');
});

// API endpoint
$routes->get('/api/kuliner', 'Api\Kuliner::index');
