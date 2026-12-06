<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

//=============================
// Authentication
//=============================
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::index');   
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
    
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('dashboard/bin-image/(:num)','Dashboard::binImage/$1');

//=============================
// Students (Properly Ordered)
//=============================
$routes->get('/students', 'Students::index');
$routes->get('/students/create', 'Students::create');
$routes->post('/students/store', 'Students::store');
$routes->get('students/lookup/(:any)', 'Students::lookup/$1'); // Specific dynamic route
$routes->get('/students/edit/(:segment)', 'Students::edit/$1');
$routes->get('students/editModal/(:segment)', 'Students::editModal/$1');
$routes->get('students/viewModal/(:segment)', 'Students::viewModal/$1');
$routes->post('/students/update/(:segment)', 'Students::update/$1');
$routes->get('/students/deactivate/(:segment)', 'Students::deactivate/$1');
$routes->get('/students/activate/(:segment)', 'Students::activate/$1');
$routes->get('/students/graduate/(:segment)', 'Students::graduate/$1');
$routes->get('/students/restore/(:segment)',  'Students::restore/$1');

$routes->get('students/promotion', 'Promotion::index');
$routes->post('students/promotion/run', 'Promotion::run');
$routes->post('students/promotion/undo', 'Promotion::undo');
$routes->get('students/promotion/history', 'Promotion::history');
//=============================
// Student Import
//=============================
$routes->get('students/import', 'StudentImport::index');
$routes->post('students/import/preview', 'StudentImport::preview');
$routes->post('students/import/process', 'StudentImport::process');

//  Put live-search HERE (before the catch-all)
$routes->get('students/live-search', 'Students::liveSearch');

// CATCH-ALL MUST GO LAST
$routes->get('/students/(:segment)', 'Students::show/$1');

//=============================
// Transactions
//=============================
$routes->get('/transactions', 'Transactions::index');
$routes->get('/transactions/create', 'Transactions::create');
$routes->post('/transactions/store', 'Transactions::store');
$routes->post('/transactions/verify', 'Transactions::verifyStudent');

//=============================
// Captured Images
//=============================
$routes->get('/captured-images', 'CapturedImages::index');
$routes->get('/captured-images/create', 'CapturedImages::create');
$routes->post('/captured-images/store', 'CapturedImages::store');
$routes->get('/captured-images/(:num)', 'CapturedImages::show/$1');

//=============================
// Fines & Student Fines
//=============================
$routes->get('/fines', 'Fines::index');
$routes->get('/fines/create', 'Fines::create');
$routes->post('/fines/store', 'Fines::store');
$routes->post('fines/update', 'Fines::update');

$routes->get('/student-fines','StudentFines::index');
$routes->get('/student-fines/create', 'StudentFines::create');
$routes->post('/student-fines/store', 'StudentFines::store');
$routes->post('/student-fines/update', 'StudentFines::update');
$routes->post('/student-fines/void', 'StudentFines::void');
//=============================
// Cleared Students
//=============================
$routes->get('/cleared-students', 'ClearedStudents::index');

//=============================
// Redemptions
//=============================
$routes->get('/redemptions', 'Redemptions::index');
$routes->get('/redemptions/create', 'Redemptions::create');
$routes->post('/redemptions/store', 'Redemptions::store');
$routes->match(['get', 'post'], '/redemptions/approve/(:num)', 'Redemptions::approve/$1');
$routes->match(['get', 'post'], '/redemptions/reject/(:num)', 'Redemptions::reject/$1');

//=============================
// Reports
//=============================
$routes->get('/reports', 'Reports::index');


//=============================
// Admins
//=============================
$routes->get('/admins', 'Admins::index');
$routes->get('/admins/create', 'Admins::create');
$routes->get('/admins/createModal', 'Admins::createModal');
$routes->post('/admins/store', 'Admins::store');
$routes->get('/admins/edit/(:num)', 'Admins::edit/$1');
$routes->get('/admins/editModal/(:num)', 'Admins::editModal/$1');
$routes->post('/admins/update/(:num)', 'Admins::update/$1');
$routes->get('/admins/deactivate/(:num)', 'Admins::deactivate/$1');
$routes->get('/admins/activate/(:num)', 'Admins::activate/$1');
$routes->get('/admins/logs', 'Admins::logs');
$routes->get('/admins/logsModal', 'Admins::logsModal');

//=============================
// Profile
//=============================
$routes->get('profile', 'Profile::index');
$routes->get('profile/edit', 'Profile::edit');
$routes->post('profile/update', 'Profile::update');
$routes->get('profile/password', 'Profile::password');
$routes->post('profile/password', 'Profile::updatePassword');
$routes->get('profile/settings', 'Profile::settings');

//=============================
// RVM Touchscreen
//=============================
$routes->get('rvm', 'RVM::splash');
$routes->get('rvm/home', 'RVM::home');
$routes->get('rvm/student-id', 'RVM::studentID');
$routes->get('rvm/verifying', 'RVM::verifying');
$routes->get('rvm/dashboard', 'RVM::dashboard');    
$routes->get('rvm/insert', 'RVM::insert');
$routes->get('/rvm/insert-plastic', 'RVM::insertPlastic');
$routes->get('rvm/processing', 'RVM::processing');
$routes->get('/rvm/waiting', 'RVM::waiting');
$routes->get('rvm/completed', 'RVM::completed');
$routes->get('rvm/balance', 'RVM::balance');
$routes->get('rvm/transactions', 'RVM::transactions');
$routes->get('rvm/redemption', 'RVM::redemption');
$routes->get('rvm/logout', 'RVM::logout');
$routes->post('rvm/processRedemption', 'RVM::processRedemption');
$routes->post('/rvm/verify', 'RVM::verifyStudent');
$routes->post('rvm/finish-transaction', 'RVM::finishTransaction'); 

    //=============================
    // API
    //=============================
    $routes->get('api/ping', 'ApiController::ping');
    $routes->post('api/start-transaction', 'ApiController::startTransaction');
    $routes->get('api/check-session', 'ApiController::checkSession');
    $routes->post('api/record-bottle', 'ApiController::recordBottle'); 
    $routes->post('api/record-invalid-item', 'ApiController::recordInvalidItem'); 
    $routes->post('api/finish-transaction', 'ApiController::finishTransaction'); 
    $routes->post('api/update-machine-status', 'ApiController::updateMachineStatus');
    $routes->get('api/machine-status', 'ApiController::machineStatus'); 
    $routes->post('api/upload-bottle-image', 'ApiController::uploadBottleImage');
    $routes->post( 'api/upload-bin-image',   'ApiController::uploadBinImage');