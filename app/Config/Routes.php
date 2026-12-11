<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Redirect root to login
$routes->get('/', static function () {
    return redirect()->to('/login');
});

// Authentication routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Dashboard routes (protected by auth filter)
$routes->group('dashboard', ['filter' => 'authfilter'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('admin', 'Dashboard::admin');
    $routes->get('staf', 'Dashboard::staf');
    $routes->get('ksm', 'Dashboard::ksm');
    $routes->get('kabid', 'Dashboard::kabid');
});

// API routes (protected by auth filter)
$routes->group('api', ['filter' => 'authfilter'], static function ($routes) {
    // Admin - User Management
    $routes->get('admin/users', 'Admin\UserManagement::getUsers');
    $routes->get('admin/users/(:num)', 'Admin\UserManagement::getUser/$1');
    $routes->post('admin/users', 'Admin\UserManagement::createUser');
    $routes->put('admin/users/(:num)', 'Admin\UserManagement::updateUser/$1');
    $routes->delete('admin/users/(:num)', 'Admin\UserManagement::deleteUser/$1');
    
    // Pesanan COD
    $routes->get('pesanan', 'Api\PesananController::index');
    $routes->get('pesanan/statistics', 'Api\PesananController::statistics');
    $routes->post('pesanan', 'Api\PesananController::create');
    $routes->get('pesanan/(:num)', 'Api\PesananController::show/$1');
    $routes->put('pesanan/(:num)', 'Api\PesananController::update/$1');
    $routes->post('pesanan/(:num)/status', 'Api\PesananController::updateStatus/$1');
    $routes->post('pesanan/(:num)/verifikasi', 'Api\PesananController::verifikasiPembayaran/$1');
    $routes->delete('pesanan/(:num)', 'Api\PesananController::delete/$1');
    
    // Driver & Armada
    $routes->get('driver', 'Api\DriverController::index');
    $routes->get('driver/available', 'Api\DriverController::getAvailable');
    $routes->post('driver', 'Api\DriverController::create');
    $routes->get('driver/(:num)', 'Api\DriverController::show/$1');
    $routes->put('driver/(:num)', 'Api\DriverController::update/$1');
    $routes->delete('driver/(:num)', 'Api\DriverController::delete/$1');
    $routes->post('driver/(:num)/toggle-status', 'Api\DriverController::toggleStatus/$1');
    
    // KSM
    $routes->get('ksm', 'Api\KsmController::index');
    $routes->get('ksm/(:num)', 'Api\KsmController::show/$1');
    
    // Tarif
    $routes->get('tarif', 'Api\TarifController::index');
    $routes->post('tarif', 'Api\TarifController::create');
    $routes->get('tarif/(:num)', 'Api\TarifController::show/$1');
    $routes->put('tarif/(:num)', 'Api\TarifController::update/$1');
    $routes->delete('tarif/(:num)', 'Api\TarifController::delete/$1');
    
    // Activity Logs
    $routes->get('activity-logs', 'Api\ActivityLogController::index');
    
    // Verifikasi (legacy - keep for compatibility)
    $routes->post('verifikasi/(:num)', 'Api\PesananController::verifikasiPembayaran/$1');
    
    // Laporan & Dashboard Stats
    $routes->get('laporan/dashboard-stats', 'Api\LaporanController::dashboardStats');
    $routes->get('laporan/chart/pesanan-trend', 'Api\LaporanController::chartPesananTrend');
    $routes->get('laporan/chart/revenue-trend', 'Api\LaporanController::chartRevenueTrend');
    $routes->get('laporan/chart/pesanan-by-status', 'Api\LaporanController::chartPesananByStatus');
    $routes->get('laporan/chart/top-ksm', 'Api\LaporanController::chartTopKSM');
    $routes->get('laporan/chart/volume-by-armada', 'Api\LaporanController::chartVolumeByArmada');
    $routes->get('laporan/export', 'Api\LaporanController::export');
});

