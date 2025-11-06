<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index');
$routes->post('/', 'Login::index');

$routes->get('/User', 'User::User');

$routes->get('/Admin', 'Admin::Admin');

$routes->get('/ManageIKU', 'Admin::ManageIKU');

$routes->get('/Sasaran_Kegiatan', 'Admin::Sasaran_Kegiatan');

$routes->get('/CreateSasaran', 'Admin::CreateSasaran');

$routes->get('/CreateFormIKU', 'Admin::CreateFormIKU');

$routes->get('/SasaranSave', 'Admin::SasaranSave');
$routes->post('/SasaranSave', 'Admin::SasaranSave');

$routes->get('/IKUFormSave', 'Admin::IKUFormSave');
$routes->post('/IKUFormSave', 'Admin::IKUFormSave');

$routes->get('/CreateIKU', 'Admin::CreateIKU');

$routes->get('/IKUSave', 'Admin::IKUSave');
$routes->post('/IKUSave', 'Admin::IKUSave');

$routes->get('/CreateManageIKU', 'Admin::CreateManageIKU');

$routes->get('/ManageIKUSave', 'Admin::ManageIKUSave');
$routes->post('/ManageIKUSave', 'Admin::ManageIKUSave');

$routes->get('/DeleteIKU/(:num)', 'Admin::DeleteIKU/$1');

$routes->get('/RedirectDeleteIKU', 'Admin::RedirectDeleteIKU');

$routes->get('/DeleteFormIKU/(:num)', 'Admin::DeleteFormIKU/$1');

$routes->get('/RedirectDeleteFormIKU', 'Admin::RedirectDeleteFormIKU');

$routes->get('/RedirectDeleteManageIKU', 'Admin::RedirectDeleteManageIKU');

$routes->get('/DeleteSasaran/(:num)', 'Admin::DeleteSasaran/$1');

$routes->get('/RedirectDeleteSasaran', 'Admin::RedirectDeleteSasaran');

$routes->get('/DeleteIKK/(:num)', 'Admin::DeleteIKK/$1');

$routes->get('/RedirectDeleteIKK', 'Admin::RedirectDeleteIKK');

$routes->get('/EditIKU/(:num)', 'Admin::EditIKU/$1');

$routes->get('/ManageIKUUpdate/(:num)', 'Admin::ManageIKUUpdate/$1');
$routes->post('/ManageIKUUpdate/(:num)', 'Admin::ManageIKUUpdate/$1');

$routes->get('/IKUUpdate/(:num)', 'Admin::IKUUpdate/$1');
$routes->post('/IKUUpdate/(:num)', 'Admin::IKUUpdate/$1');

$routes->get('/EditFormIKU/(:num)', 'Admin::EditFormIKU/$1');

$routes->get('/FormIKUUpdate/(:num)', 'Admin::FormIKUUpdate/$1');
$routes->post('/FormIKUUpdate/(:num)', 'Admin::FormIKUUpdate/$1');

$routes->get('/EditSasaran/(:num)', 'Admin::EditSasaran/$1');

$routes->get('/SasaranUpdate/(:num)', 'Admin::SasaranUpdate/$1');
$routes->post('/SasaranUpdate/(:num)', 'Admin::SasaranUpdate/$1');

$routes->get('/EditIKK/(:num)', 'Admin::EditIKK/$1');

$routes->get('/IKKUpdate/(:num)', 'Admin::IKKUpdate/$1');
$routes->post('/IKKUpdate/(:num)', 'Admin::IKKUpdate/$1');

$routes->get('/EditUser/(:num)', 'Admin::EditUser/$1');

$routes->get('/UserUpdate/(:num)', 'Admin::UserUpdate/$1');
$routes->post('/UserUpdate/(:num)', 'Admin::UserUpdate/$1');

$routes->get('/ManageUser', 'Admin::ManageUser');

$routes->get('/CreateUser', 'Admin::CreateUser');

$routes->get('/UserSave', 'Admin::UserSave');
$routes->post('/UserSave', 'Admin::UserSave');

$routes->get('/DeleteUser/(:num)', 'Admin::DeleteUser/$1');

$routes->get('/RedirectDeleteUser', 'Admin::RedirectDeleteUser');

$routes->get('/FormIKU', 'Admin::FormIKU');

$routes->get('/IKK', 'Admin::IKK');

$routes->get('/CreateIKK', 'Admin::CreateIKK');

$routes->get('/IKKSave', 'Admin::IKKSave');
$routes->post('/IKKSave', 'Admin::IKKSave');

$routes->get('/CreateDataIKU2', 'Admin::CreateDataIKU2');

$routes->get('/DataIKUSave2', 'Admin::DataIKUSave2');
$routes->post('/DataIKUSave2', 'Admin::DataIKUSave2');

$routes->get('/RedirectUbahTA', 'User::RedirectUbahTA');
$routes->get('/RedirectUbahTA2', 'User::RedirectUbahTA2');

$routes->get('/DataIKU', 'User::DataIKU');

$routes->get('/UbahTA/(:num)', 'User::UbahTA/$1');
$routes->get('/UbahTAUpdate/(:num)', 'User::UbahTAUpdate/$1');
$routes->post('/UbahTAUpdate/(:num)', 'User::UbahTAUpdate/$1');

$routes->get('/Laporan', 'User::Laporan');

$routes->get('/Capaian_Tw1', 'User::Capaian_Tw1');

$routes->get('/CreateTw1', 'User::CreateTw1');

$routes->get('/Tw1Save', 'User::Tw1Save');
$routes->post('/Tw1Save', 'User::Tw1Save');

$routes->get('/Capaian_Tw2', 'User::Capaian_Tw2');

$routes->get('/CreateTw2', 'User::CreateTw2');

$routes->get('/Tw2Save', 'User::Tw2Save');
$routes->post('/Tw2Save', 'User::Tw2Save');

$routes->get('/Capaian_Tw3', 'User::Capaian_Tw3');

$routes->get('/CreateTw3', 'User::CreateTw3');

$routes->get('/Tw3Save', 'User::Tw3Save');
$routes->post('/Tw3Save', 'User::Tw3Save');

$routes->get('/Capaian_Tw4', 'User::Capaian_Tw4');

$routes->get('/CreateTw4', 'User::CreateTw4');

$routes->get('/Tw4Save', 'User::Tw4Save');
$routes->post('/Tw4Save', 'User::Tw4Save');

$routes->get('/CreateDataIKU', 'User::CreateDataIKU');

$routes->get('/DataIKUSave', 'User::DataIKUSave');
$routes->post('/DataIKUSave', 'User::DataIKUSave');

$routes->get('/LaporanTW1', 'User::LaporanTW1');
$routes->get('/LaporanTW2', 'User::LaporanTW2');
$routes->get('/LaporanTW3', 'User::LaporanTW3');
$routes->get('/LaporanTW4', 'User::LaporanTW4');

$routes->get('/EditCapaianIKU/(:num)', 'User::EditCapaianIKU/$1');

$routes->get('/CapaianIKUUpdate/(:num)', 'User::CapaianIKUUpdate/$1');
$routes->post('/CapaianIKUUpdate/(:num)', 'User::CapaianIKUUpdate/$1');

$routes->get('/DeleteCapaianIKU/(:num)', 'User::DeleteCapaianIKU/$1');

$routes->get('/RedirectDeleteCapaianIKU', 'User::RedirectDeleteCapaianIKU');

$routes->get('/RedirectTA', 'User::RedirectTA');
$routes->get('/SelectTA', 'User::SelectTA');

$routes->get('/EditCapaian1/(:num)', 'User::EditCapaian1/$1');
$routes->get('/EditCapaian2/(:num)', 'User::EditCapaian2/$1');
$routes->get('/EditCapaian3/(:num)', 'User::EditCapaian3/$1');
$routes->get('/EditCapaian4/(:num)', 'User::EditCapaian4/$1');

$routes->get('/CapaianUpdate1/(:num)', 'User::CapaianUpdate1/$1');
$routes->post('/CapaianUpdate1/(:num)', 'User::CapaianUpdate1/$1');
$routes->get('/CapaianUpdate2/(:num)', 'User::CapaianUpdate2/$1');
$routes->post('/CapaianUpdate2/(:num)', 'User::CapaianUpdate2/$1');
$routes->get('/CapaianUpdate3/(:num)', 'User::CapaianUpdate3/$1');
$routes->post('/CapaianUpdate3/(:num)', 'User::CapaianUpdate3/$1');
$routes->get('/CapaianUpdate4/(:num)', 'User::CapaianUpdate4/$1');
$routes->post('/CapaianUpdate4/(:num)', 'User::CapaianUpdate4/$1');

$routes->get('/DeleteCapaian1/(:num)', 'User::DeleteCapaian1/$1');
$routes->get('/DeleteCapaian2/(:num)', 'User::DeleteCapaian2/$1');
$routes->get('/DeleteCapaian3/(:num)', 'User::DeleteCapaian3/$1');
$routes->get('/DeleteCapaian4/(:num)', 'User::DeleteCapaian4/$1');

$routes->get('/RedirectTw1Session', 'User::RedirectTw1Session');
$routes->get('/RedirectTw2Session', 'User::RedirectTw2Session');
$routes->get('/RedirectTw3Session', 'User::RedirectTw3Session');
$routes->get('/RedirectTw4Session', 'User::RedirectTw4Session');

$routes->get('/RedirectDeleteCapaian1', 'User::RedirectDeleteCapaian1');
$routes->get('/RedirectDeleteCapaian2', 'User::RedirectDeleteCapaian2');
$routes->get('/RedirectDeleteCapaian3', 'User::RedirectDeleteCapaian3');
$routes->get('/RedirectDeleteCapaian4', 'User::RedirectDeleteCapaian4');

$routes->get('/RedirectTw1/(:num)', 'User::RedirectTw1/$1');
$routes->get('/RedirectTw2/(:num)', 'User::RedirectTw2/$1');
$routes->get('/RedirectTw3/(:num)', 'User::RedirectTw3/$1');
$routes->get('/RedirectTw4/(:num)', 'User::RedirectTw4/$1');

$routes->get('/RedirectTw1Save/(:num)', 'User::RedirectTw1Save/$1');
$routes->post('/RedirectTw1Save/(:num)', 'User::RedirectTw1Save/$1');
$routes->get('/RedirectTw2Save/(:num)', 'User::RedirectTw2Save/$1');
$routes->post('/RedirectTw2Save/(:num)', 'User::RedirectTw2Save/$1');
$routes->get('/RedirectTw3Save/(:num)', 'User::RedirectTw3Save/$1');
$routes->post('/RedirectTw3Save/(:num)', 'User::RedirectTw3Save/$1');
$routes->get('/RedirectTw4Save/(:num)', 'User::RedirectTw4Save/$1');
$routes->post('/RedirectTw4Save/(:num)', 'User::RedirectTw4Save/$1');


$routes->get('/RedirectTWDone', 'User::RedirectTWDone');

$routes->get('/RedirectTw1Edit', 'User::RedirectTw1Edit');
$routes->get('/RedirectTw2Edit', 'User::RedirectTw2Edit');
$routes->get('/RedirectTw3Edit', 'User::RedirectTw3Edit');
$routes->get('/RedirectTw4Edit', 'User::RedirectTw4Edit');

$routes->get('/LoginUser', 'Login::LoginUser');
$routes->post('/LoginUser', 'Login::LoginUser');

$routes->get('/TahunAnggaranUser', 'TAUserController::TahunAnggaranUser');
$routes->post('/TahunAnggaranUser', 'TAUserController::TahunAnggaranUser');

$routes->get('/Index', 'Login::Index');
$routes->post('/Index', 'Login::Index');

$routes->get('/Login', 'Login::Login');
$routes->post('/Login', 'Login::Login');
$routes->get('/Login2', 'Login::Login2');
$routes->post('/Login2', 'Login::Login2');

$routes->get('/LoginAdmin', 'AdminLogin::Login');
$routes->post('/LoginAdmin', 'AdminLogin::Login');

$routes->get('/TAUser', 'Login::TAUser');

$routes->get('/RedirectTAUser', 'Login::RedirectTAUser');
$routes->get('/RedirectLogin', 'Login::RedirectLogin');
$routes->get('/RedirectLoginAdmin', 'Login::RedirectLoginAdmin');
$routes->get('/RedirectLoginUser', 'Login::RedirectLoginUser');
$routes->get('/AdminLogin', 'Login::AdminLogin');

$routes->get('/Logout', 'Login::Logout');
