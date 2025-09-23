<?php


use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');

// Rute Autentikasi
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::auth');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::saveRegister');
$routes->get('logout', 'AuthController::logout');


// Rute untuk Admin
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    
    // Rute untuk Students
    $routes->get('students', 'Admin\StudentsController::index');
    $routes->get('students/new', 'Admin\StudentsController::new');
    $routes->post('students', 'Admin\StudentsController::create');
    $routes->get('students/show/(:num)', 'Admin\StudentsController::show/$1');
    $routes->get('students/edit/(:num)', 'Admin\StudentsController::edit/$1');
    $routes->post('students/update/(:num)', 'Admin\StudentsController::update/$1');
    $routes->get('students/delete/(:num)', 'Admin\StudentsController::delete/$1');

    // Rute untuk Courses
    $routes->get('courses', 'Admin\CoursesController::index'); 
    $routes->get('api/courses', 'Admin\CoursesController::getAllCourses');
    $routes->post('api/courses', 'Admin\CoursesController::create');
    $routes->get('api/courses/(:num)', 'Admin\CoursesController::getCourse/$1');
    $routes->post('api/courses/(:num)', 'Admin\CoursesController::update/$1');
    $routes->delete('api/courses/(:num)', 'Admin\CoursesController::delete/$1');
});


// Rute untuk Mahasiswa                                                 
$routes->group('mahasiswa', ['filter' => 'role:mahasiswa'], function($routes) {
    $routes->get('dashboard', 'Mahasiswa\DashboardController::index');
    $routes->get('courses', 'Mahasiswa\CoursesController::index');
    $routes->get('api/courses', 'Mahasiswa\CoursesController::getCoursesData');
    $routes->post('api/enroll', 'Mahasiswa\CoursesController::enroll');
});