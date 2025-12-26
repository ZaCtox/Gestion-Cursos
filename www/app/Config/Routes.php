<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// Rutas principales
$routes->get('/', 'Home::index'); // Página de inicio
$routes->get('/quienes_somos', 'QuienesSomos::index'); // Página "Quiénes somos"
$routes->get('/mantenimiento', 'Mantenimiento::index'); // Página de mantenimiento
$routes->get('/productos', 'Productos::index'); // Catálogo fallido n1
$routes->get('catalogo', 'Catalogo::index'); // Catálogo fallido n2
$routes->post('/producto/agregar', 'Productos::agregar');
$routes->post('/producto/editar/(:num)', 'Productos::editar/$1');
$routes->get('/producto/eliminar/(:num)', 'Productos::eliminar/$1');

$routes->post('/carrito/agregar', 'Carrito::agregar');
$routes->get('/carrito', 'Carrito::mostrar');
$routes->get('/carrito/eliminar/(:num)', 'Carrito::eliminar/$1');
$routes->get('/carrito/pagar', 'Carrito::pagar');
$routes->post('carrito/confirmarPago', 'Carrito::confirmarPago');
$routes->post('carrito/vaciarCarrito', 'Carrito::vaciarCarrito');
$routes->get('carrito/getCarritoCount', 'Carrito::getCarritoCount');


// Administración
$routes->get('/admin', 'Productos::admin'); // Administración
$routes->get('/dashboard', 'AdminController::index'); // Página de administración
$routes->get('/login', 'AuthController::login');
$routes->post('/loginPost', 'AuthController::loginPost');
$routes->get('/register', 'AuthController::register');
$routes->post('/registerPost', 'AuthController::registerPost');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/admin', 'AdminController::index'); // Ver usuarios
$routes->get('/admin/delete/(:num)', 'AdminController::delete/$1'); // Eliminar usuario

//Provisorio
$routes->get('/ver', 'Ver::index'); // Página de catálogo Provisorio