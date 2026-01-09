<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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


// =======================
// IMPORTANT: Article Detail Routes HARUS DI PALING ATAS!
// =======================
$route['artikel/(:any)'] = 'artikel_detail/index/$1';
  // Ubah dari (:num) ke (:any) untuk slug

// =======================
// Default & Auth
// =======================
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['register'] = 'auth/register';


// =======================
// Admin Dashboard
// =======================
$route['admin/dashboard'] = 'admin_dashboard/index';
$route['admin'] = 'admin_dashboard/index';
$route['dashboard'] = 'admin_dashboard/index';


// =======================
// Admin Artikel
// =======================
$route['artikel'] = 'admin_artikel/index';
$route['admin/artikel'] = 'admin_artikel/index';
$route['artikel/store'] = 'admin_artikel/store';
$route['admin/artikel/store'] = 'admin_artikel/store';
$route['artikel/update/(:num)'] = 'admin_artikel/update/$1';
$route['admin/artikel/update/(:num)'] = 'admin_artikel/update/$1';
$route['artikel/delete/(:num)'] = 'admin_artikel/delete/$1';
$route['admin/artikel/delete/(:num)'] = 'admin_artikel/delete/$1';


// =======================
// Admin Agenda
// =======================
$route['agenda'] = 'admin_agenda/index';
$route['admin/agenda'] = 'admin_agenda/index';
$route['agenda/store'] = 'admin_agenda/store';
$route['admin/agenda/store'] = 'admin_agenda/store';
$route['agenda/update/(:num)'] = 'admin_agenda/update/$1';
$route['admin/agenda/update/(:num)'] = 'admin_agenda/update/$1';
$route['agenda/delete/(:num)'] = 'admin_agenda/delete/$1';
$route['admin/agenda/delete/(:num)'] = 'admin_agenda/delete/$1';


// =======================
// Admin Experiences
// =======================
$route['experiences'] = 'admin_experiences/index';
$route['admin/experiences'] = 'admin_experiences/index';
$route['experiences/store'] = 'admin_experiences/store';
$route['admin/experiences/store'] = 'admin_experiences/store';
$route['experiences/update/(:num)'] = 'admin_experiences/update/$1';
$route['admin/experiences/update/(:num)'] = 'admin_experiences/update/$1';
$route['experiences/delete/(:num)'] = 'admin_experiences/delete/$1';
$route['admin/experiences/delete/(:num)'] = 'admin_experiences/delete/$1';
$route['experiences/delete_photo/(:num)'] = 'admin_experiences/delete_photo/$1';
$route['admin/experiences/delete_photo/(:num)'] = 'admin_experiences/delete_photo/$1';


// =======================
// Admin Karya (Student Works)
// =======================
$route['student_works'] = 'admin_karya/index';
$route['admin/karya'] = 'admin_karya/index';
$route['student_works/store'] = 'admin_karya/store';
$route['admin/karya/store'] = 'admin_karya/store';
$route['student_works/update/(:num)'] = 'admin_karya/update/$1';
$route['admin/karya/update/(:num)'] = 'admin_karya/update/$1';
$route['student_works/delete/(:num)'] = 'admin_karya/delete/$1';
$route['admin/karya/delete/(:num)'] = 'admin_karya/delete/$1';


// =======================
// Frontend Routes
// =======================
$route['home'] = 'home/index';
$route['welcome'] = 'welcome/index';
$route['karya'] = 'karya_page/index';
$route['karya/detail/(:num)'] = 'karya_page/detail/$1';
$route['artikel/(:any)'] = 'artikel_detail/index/$1';
