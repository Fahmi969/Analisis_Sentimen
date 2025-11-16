<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::index');
$routes->get('/inputteks', 'Inputteks::index');
$routes->post('/inputteks/process', 'Inputteks::process');
$routes->get('/inputteks/reset', 'Inputteks::reset');
$routes->get('/dataset', 'Dataset::index');
$routes->get('/dataset/uploadForm', 'Dataset::uploadForm');
$routes->post('/dataset/upload', 'Dataset::upload');
$routes->get('/dataset/deleteAll', 'Dataset::deleteAll');
$routes->get('/preprocessing', 'Preprocessing::hasil_preprocessing');
$routes->post('/preprocessing/process', 'Preprocessing::process');
$routes->get('/klasifikasi', 'Klasifikasi::index');
$routes->post('/klasifikasi/process', 'Klasifikasi::process');
$routes->get('/visualisasi', 'Visualisasi::index');
$routes->get('/dataset/download-template', 'Dataset::downloadTemplate');
$routes->post('/preprocessing/label/(:num)', 'Preprocessing::label/$1');
$routes->get('/preprocessing/hasil_preprocessing', 'Preprocessing::hasil_preprocessing');
$routes->get('klasifikasi/result', 'Klasifikasi::result');

// Routes untuk download visualisasi
$routes->get('/visualisasi/saveVisualisasi/(:segment)', 'Visualisasi::saveVisualisasi/$1');
$routes->get('/klasifikasi/saveHeatmap', 'Klasifikasi::saveHeatmap');