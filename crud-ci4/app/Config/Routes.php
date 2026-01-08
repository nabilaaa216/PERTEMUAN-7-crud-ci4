<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
$routes->get('/', 'Barang::index');
$routes->get('/barang', 'Barang::index');
$routes->get('/barang/new', 'Barang::new');
$routes->post('/barang/create', 'Barang::create');

$routes->get('/barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('/barang/update/(:num)', 'Barang::update/$1');
$routes->get('/barang/hapus/(:num)', 'Barang::hapus/$1');

//pelanggan crud
$routes->get('/pelanggan', 'Pelanggan::index');
$routes->get('/pelanggan/new', 'Pelanggan::new');
$routes->post('/pelanggan/create', 'Pelanggan::create');

$routes->get('/pelanggan/edit/(:num)', 'Pelanggan::edit/$1');
$routes->post('/pelanggan/update/(:num)', 'Pelanggan::update/$1');
$routes->get('/pelanggan/hapus/(:num)', 'Pelanggan::hapus/$1');

//transaksi crud
$routes->get('/transaksi', 'Transaksi::index');
$routes->get('/transaksi/new', 'Transaksi::new');
$routes->post('/transaksi/create', 'Transaksi::create');

$routes->get('/transaksi/edit/(:num)', 'Transaksi::edit/$1');
$routes->post('/transaksi/update/(:num)', 'Transaksi::update/$1');
$routes->get('/transaksi/hapus/(:num)', 'Transaksi::hapus/$1');

//detail transaksi crud
$routes->get('detail-transaksi/(:num)', 'DetailTransaksi::index/$1');
$routes->post('detail-transaksi/store', 'DetailTransaksi::store');
$routes->get('detail-transaksi/delete/(:num)', 'DetailTransaksi::delete/$1');
