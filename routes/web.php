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

Route::get('/', 'IndexController@index')->name('index');

// route for formulir
Route::get('/formulir-ppdb', 'IndexController@formulir')->name('formulir-ppdb');

Route::post('/send-email', 'IndexController@send_email');


//==============route for login admin start=====================
Route::get('administrator-login', 'Admin\AdminController@admin_login')->name('administrator-login');
Route::post('/admin-login-check','Admin\AdminController@admin_login_check');

//route for admin log out
Route::get('/admin-logout','Admin\AdminController@admin_logout');
//==============route for login admin end=====================
// route for admin
Route::get('administrator', 'Admin\AdminController@index')->name('administrator');

//route for guru
Route::resource('admin-guru', 'Admin\GuruController');

//route for Slider
Route::resource('admin-slider', 'Admin\SliderController');

//route for Slider
Route::resource('admin-kegiatan', 'Admin\KegiatanController');

//route for Slider
Route::resource('admin-ulasan', 'Admin\UlasanController');

//route for pendaftaran
Route::resource('admin-pendaftaran', 'Admin\PendaftaranController');

Route::get('admin-print-pendaftaran/{id}', 'Admin\PendaftaranController@print_pendaftaran')->name('admin-print-pendaftaran');

//route for contohformulir
Route::resource('admin-contohformulir', 'Admin\ContohFormulirController');

//route for profile
Route::resource('admin-profile', 'Admin\ProfileController');


Route::group(['middleware' => 'revalidate'], function()
{
    // Routes yang mau di revalidate masukan di sini
 
    // route for admin
	Route::get('administrator', 'Admin\AdminController@index')->name('administrator');

	//route for guru
	Route::resource('admin-guru', 'Admin\GuruController');

	//route for Slider
	Route::resource('admin-slider', 'Admin\SliderController');

	//route for Slider
	Route::resource('admin-kegiatan', 'Admin\KegiatanController');

	//route for Slider
	Route::resource('admin-ulasan', 'Admin\UlasanController');

	//route for pendaftaran
	Route::resource('admin-pendaftaran', 'Admin\PendaftaranController');
	Route::get('admin-print-pendaftaran/{id}', 'Admin\PendaftaranController@print_pendaftaran')->name('admin-print-pendaftaran');
	
	//route for contohformulir
    Route::resource('admin-contohformulir', 'Admin\ContohFormulirController');

	//route for profile
	Route::resource('admin-profile', 'Admin\ProfileController');


});