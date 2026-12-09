<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/auth/index';
$route['login/process'] = 'auth/auth/login';
$route['logout'] = 'auth/auth/logout';

$route['admin/dashboard'] = 'admin/admin/dashboard';
$route['petugas/dashboard'] = 'petugas/petugas/dashboard';
$route['dokter/dashboard'] = 'dokter/dokter/dashboard';

$route['admin/users/create'] = 'admin/users/create';
$route['admin/users/store'] = 'admin/users/store';
$route['admin/users/edit/(:num)'] = 'admin/users/edit/$1';
$route['admin/users/update/(:num)'] = 'admin/users/update/$1';

// Petugas - Data Pasien
$route['petugas/patients'] = 'petugas/patients/index';
$route['petugas/patients/create'] = 'petugas/patients/create';
$route['petugas/patients/store'] = 'petugas/patients/store';
$route['petugas/patients/edit/(:num)'] = 'petugas/patients/edit/$1';
$route['petugas/patients/update/(:num)'] = 'petugas/patients/update/$1';
$route['petugas/patients/deactivate/(:num)'] = 'petugas/patients/deactivate/$1';
$route['petugas/patients/delete/(:num)'] = 'petugas/patients/delete/$1';

// Petugas - Data Pendaftaran Rawat Jalan
$route['petugas/registrations'] = 'petugas/registrations/index';
$route['petugas/registrations/create'] = 'petugas/registrations/create';
$route['petugas/registrations/doctors/(:num)'] =
    'petugas/registrations/doctors_by_polyclinic/$1';
$route['petugas/registrations/store'] = 'petugas/registrations/store';
$route['petugas/registrations/detail/(:num)'] =
    'petugas/registrations/detail/$1';
$route['petugas/registrations/edit/(:num)'] =
    'petugas/registrations/edit/$1';
$route['petugas/registrations/update/(:num)'] =
    'petugas/registrations/update/$1';
$route['petugas/registrations/cancel/(:num)'] =
    'petugas/registrations/cancel/$1';
$route['petugas/examinations'] =
    'petugas/examinations/index';
$route['petugas/examinations/detail/(:num)'] =
    'petugas/examinations/detail/$1';
$route['petugas/registrations/examination/(:num)'] =
    'petugas/registrations/examination/$1';
$route['petugas/registrations/examination/store/(:num)'] =
    'petugas/registrations/store_examination/$1';
$route['petugas/examinations/detail/(:num)'] =
    'petugas/examinations/detail/$1';


$route['dokter/dashboard'] = 'dokter/dokter/dashboard';
$route['dokter/registrations'] = 'dokter/dokter/registrations';
$route['dokter/registrations/examination/(:num)'] =
    'dokter/dokter/examination/$1';
$route['dokter/registrations/examination/store/(:num)'] =
    'dokter/dokter/store_examination/$1';
$route['dokter/examinations'] = 'dokter/dokter/history';
