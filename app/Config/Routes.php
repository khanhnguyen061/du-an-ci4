<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->match(['get', 'post'],'/', 'Home::index');
$routes->match(['get', 'post'],'/logout', 'auth\authControl::logout');
$routes->match(['get', 'post'], '/login', 'auth\authControl::login');
$routes->match(['get', 'post'], '/register', 'auth\authControl::register');
$routes->get('/user', 'User::index', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/roomAdd', 'Admin::insertRoom', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/user/insertBooking', 'User::insertBookings');
$routes->match(['get', 'post'], '/user/listroom', 'User::danhsachPhong');
$routes->match(['get', 'post'], '/admin/roomEdit', 'Admin::editRoom',['filter' => 'auth']);
$routes->match(['get', 'post'], 'admin/roomEdit/(:num)', 'Admin::editRoom/$1',['filter' => 'auth']);
$routes->post('user/deleteBooking', 'User::deleteBooking');
$routes->post('user/editBooking', 'User::editBooking');
$routes->get('/admin', 'Admin::index', ['filter' => 'auth']);
$routes->get('/user', 'User::index', ['filter' => 'authUser']);
$routes->get('roomDetail/(:num)', 'Admin::roomDetail/$1');
$routes->get('/admin/rooms/filter', 'Admin::filterRooms');