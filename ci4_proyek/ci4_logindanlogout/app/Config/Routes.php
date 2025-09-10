<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index'); 
$routes->get('login', 'Login::index');  
$routes->post('login/auth', 'Login::auth');   
$routes->get('logout', 'Login::logout');       // proses logout  
$routes->get('/home', 'Home::index'); 
$routes->get('/berita', 'Berita::index'); 
$routes->get('/mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/detail/(:segment)', 'Mahasiswa::detail/$1');


