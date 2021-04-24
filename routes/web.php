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

Route::get('/login','authController@login_page');
Route::post('/_login','authController@login');
Route::get('/logout','authController@logout');

Route::get('/partners','partnersController@viewAll');
Route::get('/partners/create','partnersController@create_form');

Route::get('/users','usersController@viewAll');

Route::get('/users/view/{id}','usersController@viewById');



Route::get('/soporte','miController@soporte');

Route::get('/doc_verify/{doc_token}','reportsController@verify');
Route::get('/reports/create','reportsController@create');
Route::get('/reports/create/info_user/{uid}','reportsController@create_info_user');

Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index');