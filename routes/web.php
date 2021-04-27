<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/','miController@welcome');

//INICIO/ CIERRE DE SESIÓN
Route::get('/login','authController@login_page')->middleware('not.auth');
Route::post('/_login','authController@login');
Route::get('/logout','authController@logout')->middleware('auth.session');

//SOCIOS
Route::get('/partners/all','partnersController@viewAll')->middleware('auth.session');
Route::get('/partners/view/{id}','partnersController@view')->middleware('auth.session');
Route::get('/partners/create','partnersController@create_form')->middleware('auth.session');
Route::get('/partners/','partnersController@searchByDocument');
//USUARIOS
Route::get('/users','usersController@viewAll')->middleware('auth.session');
Route::get('/users/view/{id}','usersController@viewById')->middleware('auth.session');
Route::get('/users/edit/{user_id}/status_to/{new_status}','usersController@setStatusTo')->middleware('auth.session');


//DOCUMENTOS Y REPORTES
Route::get('/doc_verify/{doc_token}','reportsController@verify')->middleware('auth.session');
Route::get('/reports/create','reportsController@create')->middleware('auth.session');
Route::get('/reports/create/info_user/{uid}','reportsController@create_info_user')->middleware('auth.session');

//RESET PWD
Route::get('resetpassword','resetPwdController@reset_pwd_send_email')->middleware('not.auth');
Route::get('resetpassword/{pwd_token}','resetPwdController@reset_pwd_form')->middleware('not.auth');

//SOPORTE
Route::get('/support','supportController@supportPage')->middleware('auth.session');
Route::get('/support/ticket/{id}','miController@soporte')->middleware('auth.session');
Route::get('/support/create','supportController@create')->middleware('auth.session');
Route::get('/support/create-ticket','supportController@create-ticket')->middleware('auth.session');
Route::get('/support/view_status','supportController@info_ticket_form');

//OTRAS RUTAS
Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index');

Route::get('test', 'partnersController@test');
