<?php
use CodeIgniter\Router\RouteCollection;
/**
 * @var RouteCollection $routes
 */

// Halaman utama (single-page scroll)
$routes->get('/', 'Portfolio::index');
$routes->get('/profile', 'Portfolio::profile');

// Halaman terpisah (buat di menu burger)
$routes->get('/pendidikan', 'Portfolio::pendidikan');
$routes->get('/pengalaman', 'Portfolio::pengalaman');
$routes->get('/keahlian', 'Portfolio::keahlian');
$routes->get('/portofolio', 'Portfolio::portofolio');

// Halaman detail proyek (buat diklik dari portofolio)
$routes->get('/project/(:num)', 'Portfolio::projectDetail/$1');