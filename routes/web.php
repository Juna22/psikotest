<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;


use App\Http\Controllers\AdminHomeController;

use App\Http\Controllers\PlantController;
use App\Http\Controllers\TsLevelJabController;
use App\Http\Controllers\TsGroupTestController;
use App\Http\Controllers\TsSoalTestController;
use App\Http\Controllers\TsPesertaController;
use App\Http\Controllers\TsTestHeaderController;
use App\Http\Controllers\TsTestHeaderGroupController;
use App\Http\Controllers\TsTestHistoryController;
use App\Http\Controllers\HomeUserInfoController;
use App\Http\Controllers\TsUserManualController;




use App\Http\Controllers\UserController;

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



Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login/authenticate', [LoginController::class, 'login'])->name('authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/changepwd', [HomeController::class, 'changepwd'])->name('changepwd');
    Route::get('/dashboard/getactivity', [HomeController::class, 'getactivity'])->name('getactivity');
    Route::get('/dashboard/showactivity/{id}', [HomeController::class, 'showactivity'])->name('showactivity');
    Route::get('/dashboard/showtest/{id}', [HomeController::class, 'showtest'])->name('showtest');
    Route::post('/dashboard/latihansubmit', [HomeController::class, 'latihansubmit'])->name('latihansubmit');
    Route::post('/dashboard/starttest', [HomeController::class, 'starttest'])->name('starttest');
    Route::post('/dashboard/savesoal', [HomeController::class, 'savesoal'])->name('savesoal');

    Route::get('/admin/home', [AdminHomeController::class, 'index'])->name('admin.home')->middleware('is_admin');
    Route::get('/admin/resetpassword', [AdminHomeController::class, 'resetpassword'])->name('admin.resetpassword')->middleware('is_admin');
    Route::resource('/admin/plants', PlantController::class)->except('create')->middleware('is_admin');
    Route::resource('/admin/homeuserinfo', HomeUserInfoController::class)->except('create')->middleware('is_admin');
    Route::resource('/admin/leveljabs', TsLevelJabController::class)->middleware('is_admin');

    Route::resource('/admin/soaltest', TsSoalTestController::class)->middleware('is_admin');
    Route::post('/admin/datatest/updatestatus', [TsSoalTestController::class, 'updatestatus'])->name('admin.updatestatussoal')->middleware('is_admin');
    Route::post('/admin/datatest/getformsoal', [TsSoalTestController::class, 'getformsoal'])->name('admin.getformsoal')->middleware('is_admin');
    Route::post('/admin/datatest/savesoal', [TsSoalTestController::class, 'savesoal'])->name('admin.savesoal')->middleware('is_admin');
    Route::post('/admin/datatest/hapussoal', [TsSoalTestController::class, 'hapussoal'])->name('admin.hapussoal')->middleware('is_admin');


    Route::resource('/admin/grouptest', TsGroupTestController::class)->middleware('is_admin');
    Route::resource('/admin/peserta', TsPesertaController::class)->middleware('is_admin');
    Route::post('/admin/peserta/regeneratepass', [TsPesertaController::class, 'regeneratepass'])->name('regeneratepass');

    Route::resource('/admin/datatest', TsTestHeaderController::class)->middleware('is_admin');
    Route::post('/admin/datatest/loadtabletest', [TsTestHeaderController::class, 'loadtabletest'])->name('loadtabletest')->middleware('is_admin');
    Route::post('/admin/datatest/resettest', [TsTestHeaderController::class, 'resettest'])->name('admin.resettest')->middleware('is_admin');
    Route::post('/admin/datatest/getpesertatest', [TsTestHeaderController::class, 'getpesertatest'])->name('getpesertatest')->middleware('is_admin');
    Route::post('/admin/datatest/getresume', [TsTestHeaderController::class, 'getresume'])->name('admin.getresume')->middleware('is_admin');
    Route::post('/admin/datatest/saveresume', [TsTestHeaderController::class, 'saveresume'])->name('admin.saveresume')->middleware('is_admin');
    Route::get('/admin/datatest/cetakpdf/{id}', [TsTestHeaderController::class, 'cetakpdf'])->name('admin.cetakpdf')->middleware('is_admin');

    Route::resource('/admin/datatestgroup', TsTestHeaderGroupController::class)->middleware('is_admin');
    Route::post('/admin/datatestgroup/loadtabletest', [TsTestHeaderGroupController::class, 'loadtabletest'])->name('loadtabletest')->middleware('is_admin');
    Route::post('/admin/datatestgroup/getpesertatest', [TsTestHeaderGroupController::class, 'getpesertatest'])->name('getpesertatest')->middleware('is_admin');
    Route::post('/admin/datatestgroup/gettestpeserta', [TsTestHeaderGroupController::class, 'gettestpeserta'])->name('gettestpeserta')->middleware('is_admin');
    Route::post('/admin/datatestgroup/saveresume', [TsTestHeaderGroupController::class, 'saveresume'])->name('admin.saveresume')->middleware('is_admin');
    Route::post('/admin/datatestgroup/updatejamtest', [TsTestHeaderGroupController::class, 'updatejamtest'])->name('admin.updatejamtest')->middleware('is_admin');
    Route::get('/admin/datatestgroup/cetakpdf/{id}', [TsTestHeaderGroupController::class, 'cetakpdf'])->name('admin.cetakpdf')->middleware('is_admin');
    Route::get('/admin/datatestgroup/showHasil/{id}', [TsTestHeaderGroupController::class, 'showHasil'])->name('admin.showHasil')->middleware('is_admin');
    Route::post('/admin/datatestgroup/detailuser', [TsTestHeaderGroupController::class, 'getDetailPeserta'])->name('getDetailPeserta')->middleware('is_admin');
    Route::post('/admin/datatestgroup/savePeserta', [TsTestHeaderGroupController::class, 'savePeserta'])->name('savePeserta')->middleware('is_admin');
    Route::post('/admin/datatestgroup/deletePeserta', [TsTestHeaderGroupController::class, 'deletePeserta'])->name('deletePeserta')->middleware('is_admin');
    Route::post('/admin/datatestgroup/getDetailPesertaTest', [TsTestHeaderGroupController::class, 'getDetailPesertaTest'])->name('getDetailPesertaTest')->middleware('is_admin');
    Route::post('/admin/datatestgroup/updatePeserta', [TsTestHeaderGroupController::class, 'updatePeserta'])->name('updatePeserta')->middleware('is_admin');


    Route::resource('/admin/testhistory', TsTestHistoryController::class)->middleware('is_admin');
    Route::post('/admin/testhistory/gethistory', [TsTestHistoryController::class, 'gethistory'])->name('admin.gethistory')->middleware('is_admin');

    Route::resource('/admin/users', UserController::class)->middleware('is_admin');

    Route::resource('/admin/usermanual', TsUserManualController::class)->middleware('is_admin');
});