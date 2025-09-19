<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Pages::index');
$routes->get('/shoping', 'Pages::shoping');
$routes->get('/contact', 'Pages::contact');
$routes->get('/address', 'Pages::address');
$routes->get('/about', 'Pages::about');

// =======================
// Login, Register, Forgot
// =======================
$routes->group('access', function($routes) {
    $routes->get('index', 'Access::index');

    $routes->get('register', 'Access::register');
    // $routes->post('register', 'Access::doRegister');

    $routes->get('login', 'Access::login');
    // $routes->post('login', 'Access::doLogin');
    $routes->get('loginDua', 'Access::loginDua');

    $routes->get('forgot', 'Access::forgot');
    // $routes->post('forgot', 'Access::doForgot');

    // Logic (pakai AuthController bawaan Myth\Auth) yang sudah di publish 
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->post('Register', 'AuthController::attemptRegister');
    $routes->post('forgot', 'AuthController::attemptForgot');
});


$routes->get('/admin', 'Admin\admin::index');
$routes->get('/konten', 'Admin\admin::konten');
$routes->get('/edit/(:num)', 'Admin\admin::updateHome/$1');
$routes->post('/update/(:num)', 'Admin\admin::prosesUpdate/$1');