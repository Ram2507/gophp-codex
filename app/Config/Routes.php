<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Pages::home');
$routes->get('services', 'Pages::services');
$routes->get('courses', 'Pages::courses');
$routes->get('courses/(:segment)', 'Pages::courseDetails/$1');
$routes->get('course-details', 'Pages::courseDetails');
$routes->get('learning-paths', 'Pages::learningPaths');
$routes->get('projects', 'Pages::projects');
$routes->get('contact', 'Pages::contact');

// Auth routes
$routes->get('register', 'AuthController::register', ['filter' => 'guest']);
$routes->post('register', 'AuthController::registerPost', ['filter' => 'guest']);
$routes->get('activate', 'AuthController::activate');
$routes->get('login', 'AuthController::login', ['filter' => 'guest']);
$routes->post('login', 'AuthController::loginPost', ['filter' => 'guest']);
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);
$routes->get('forgot-password', 'AuthController::forgotPassword', ['filter' => 'guest']);
$routes->post('forgot-password', 'AuthController::forgotPasswordPost', ['filter' => 'guest']);
$routes->get('reset-password', 'AuthController::resetPassword', ['filter' => 'guest']);
$routes->post('reset-password', 'AuthController::resetPasswordPost', ['filter' => 'guest']);

// Dashboard routes
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('profile', 'Dashboard::editProfile', ['filter' => 'auth']);
$routes->post('profile', 'Dashboard::updateProfile', ['filter' => 'auth']);
$routes->get('change-password', 'Dashboard::changePassword', ['filter' => 'auth']);
$routes->post('change-password', 'Dashboard::changePasswordPost', ['filter' => 'auth']);
$routes->get('avatar', 'Dashboard::avatar', ['filter' => 'auth']);
$routes->post('avatar', 'Dashboard::uploadAvatar', ['filter' => 'auth']);

// Admin routes
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin\\Dashboard::index');
    $routes->get('change-password', 'Admin\\AccountController::changePassword');
    $routes->post('change-password', 'Admin\\AccountController::changePasswordPost');
    $routes->get('users', 'Admin\\UserCrudController::index');
    $routes->get('users/create', 'Admin\\UserCrudController::create');
    $routes->post('users', 'Admin\\UserCrudController::store');
    $routes->get('users/(:num)/edit', 'Admin\\UserCrudController::edit/$1');
    $routes->post('users/(:num)', 'Admin\\UserCrudController::update/$1');
    $routes->post('users/(:num)/delete', 'Admin\\UserCrudController::delete/$1');
    $routes->get('courses', 'Admin\\CourseCrudController::index');
    $routes->get('courses/create', 'Admin\\CourseCrudController::create');
    $routes->post('courses', 'Admin\\CourseCrudController::store');
    $routes->get('courses/(:num)/edit', 'Admin\\CourseCrudController::edit/$1');
    $routes->post('courses/(:num)', 'Admin\\CourseCrudController::update/$1');
    $routes->post('courses/(:num)/delete', 'Admin\\CourseCrudController::delete/$1');
});
