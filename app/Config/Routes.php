<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/home', 'Home::index');
$routes->match(['get', 'post'],'/home', 'auth\authControl::logout');
$routes->match(['get', 'post'], '/login', 'auth\authControl::login');
$routes->match(['get', 'post'], '/register', 'auth\authControl::register');
$routes->match(['get', 'post'], '/admin', 'Admin::index');
$routes->match(['get', 'post'], '/user', 'User::index');
$routes->match(['get', 'post'], '/admin/roomAdd', 'Admin::insertRoom');
$routes->match(['get', 'post'], '/user/insertBooking', 'User::insertBookings');
$routes->match(['get', 'post'], '/user/listroom', 'User::danhsachPhong');
$routes->match(['get', 'post'], '/admin/roomEdit/(:num)', 'Admin::editRoom/$1');
$routes->match(['get', 'post'], '/admin/roomEdit', 'Admin::editRoom');
$routes->post('user/deleteBooking', 'User::deleteBooking');
$routes->post('user/editBooking', 'User::editBooking');
$routes->setAutoRoute(true);