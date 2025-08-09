<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// change status guru
Route::post('/admin-guru/{id}/change-status', 'Admin\GuruController@change_status');

// change status slider
Route::post('/admin-slider/{id}/change-status', 'Admin\SliderController@change_status');

// change status pendaftaran
Route::post('/admin-pendaftaran/{id}/change-status', 'Admin\PendaftaranController@change_status');

// change status Kegiatan
Route::post('/admin-kegiatan/{id}/change-status', 'Admin\KegiatanController@change_status');

// change status Ulasan
Route::post('/admin-ulasan/{id}/change-status', 'Admin\UlasanController@change_status');