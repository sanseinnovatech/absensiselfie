<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin'] = 'admin/dashboard';
$route['admin/dosen'] = 'admin/dosen';
$route['admin/add_dosen'] = 'admin/add_dosen';
$route['admin/edit_dosen/(:any)'] = 'admin/edit_dosen/$1';
$route['admin/delete_dosen/(:any)'] = 'admin/delete_dosen/$1';

$route['admin/matakuliah'] = 'admin/matakuliah';
$route['admin/add_matakuliah'] = 'admin/add_matakuliah';
$route['admin/edit_matakuliah/(:any)'] = 'admin/edit_matakuliah/$1';
$route['admin/delete_matakuliah/(:any)'] = 'admin/delete_matakuliah/$1';

$route['admin/mahasiswa'] = 'admin/mahasiswa';
$route['admin/add_mahasiswa'] = 'admin/add_mahasiswa';
$route['admin/edit_mahasiswa/(:any)'] = 'admin/edit_mahasiswa/$1';
$route['admin/delete_mahasiswa/(:any)'] = 'admin/delete_mahasiswa/$1';

$route['admin/lokasi'] = 'admin/lokasi';
$route['admin/add_lokasi'] = 'admin/add_lokasi';
$route['admin/edit_lokasi/(:any)'] = 'admin/edit_lokasi/$1';
$route['admin/delete_lokasi/(:any)'] = 'admin/delete_lokasi/$1';

$route['admin/izin'] = 'admin/izin';
$route['admin/absensi'] = 'admin/absensi';

$route['dosen'] = 'dosen/dashboard';
$route['dosen/mahasiswa'] = 'dosen/mahasiswa';
$route['dosen/add_mahasiswa'] = 'dosen/add_mahasiswa';
$route['dosen/edit_mahasiswa/(:any)'] = 'dosen/edit_mahasiswa/$1';
$route['dosen/delete_mahasiswa/(:any)'] = 'dosen/delete_mahasiswa/$1';

$route['dosen/absensi/(:any)'] = 'dosen/absensi/$1';
$route['dosen/izin'] = 'dosen/izin';
$route['dosen/update_izin/(:any)/(:any)'] = 'dosen/update_izin/$1/$2';

$route['mahasiswa'] = 'mahasiswa/profil';
$route['mahasiswa/absensi'] = 'mahasiswa/absensi';
$route['mahasiswa/izin'] = 'mahasiswa/izin';


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need to it be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
