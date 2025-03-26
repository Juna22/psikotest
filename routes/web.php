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

use App\Http\Controllers\EvaluationCategoryController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EvaluationIndicatorController;
use App\Http\Controllers\EvaluationMtController;


use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MtQuestion;
use App\Http\Controllers\MtQuestionController;
use App\Http\Controllers\MtTestHeaderController;
use App\Http\Controllers\MonitoringMtController;
use App\Http\Controllers\MtPesertaController;
use App\Http\Controllers\UserController;
use App\Models\MtTestHeader;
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



// Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
// Route::post('/login/authenticate', [LoginController::class, 'login'])->name('authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login/authenticate', [LoginController::class, 'login'])->name('authenticate');

// Route::middleware(['auth.guard:external'])->group(function () {
//     Route::get('/', [HomeController::class, 'index'])->name('dashboard');
// });

Route::middleware(['auth.custome'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('dashboard');
    Route::post('post-employee', [EmployeeController::class, 'postEmployee']);
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::post('/store', [HomeController::class, 'store'])->name('store');
    Route::post('/dashboard/changepwd', [HomeController::class, 'changepwd'])->name('changepwd');
    Route::get('/dashboard/getactivity', [HomeController::class, 'getactivity'])->name('getactivity');

    Route::get('/dashboard/report', [HomeController::class, 'report'])->name('report');  
    Route::get('/dashboard/showreport/{id}', [HomeController::class, 'showreport'])->name('showreport');

    Route::get('/dashboard/evtrainer', [HomeController::class, 'evtrainer'])->name('evtrainer');  
    Route::get('/dashboard/evform/{id}', [HomeController::class, 'evform'])->name('evform');  
    Route::post('/storevaluation', [HomeController::class, 'storevaluation'])->name('storevaluation'); 
    Route::get('/dashboard/showevt/{id}', [HomeController::class, 'showevt'])->name('showevt');


    Route::get('/dashboard/getmttest', [HomeController::class, 'getmttest'])->name('getmttest');
    Route::get('/dashboard/showactivity/{id}', [HomeController::class, 'showactivity'])->name('showactivity');
    Route::get('/dashboard/showtest/{id}', [HomeController::class, 'showtest'])->name('showtest');
    Route::get('/dashboard/showmttest/{id}', [HomeController::class, 'showmttest'])->name('showmttest');
    Route::get('/dashboard/showdetail/{id}', [HomeController::class, 'showdetail'])->name('showdetail');
    Route::post('/dashboard/latihansubmit', [HomeController::class, 'latihansubmit'])->name('latihansubmit');
    Route::post('/dashboard/storemttest', [HomeController::class, 'storemttest'])->name('storemttest');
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

    Route::resource('/admin/evaluationcategory', EvaluationCategoryController::class)->middleware('is_admin');  
    Route::resource('/admin/evaluationindicator', EvaluationIndicatorController::class)->middleware('is_admin');  
    Route::post('/admin/evaluationindicator/getcategory', [EvaluationIndicatorController::class, 'getcategory'])->name('getcategory')->middleware('is_admin');
    Route::post('/admin/evaluationindicator/newstore', [EvaluationIndicatorController::class, 'newstore'])->name('newstore')->middleware('is_admin');

    Route::resource('/admin/evaluation', EvaluationController::class)->middleware('is_admin');  
    Route::get('/admin/evaluation/schedule', [EvaluationController::class, 'schedule'])->name('schedule')->middleware('is_admin');
    Route::post('/admin/evaluation/store', [EvaluationController::class, 'store'])->name('store')->middleware('is_admin');
    Route::get('/admin/evaluation/edit/{id}', [EvaluationController::class, 'edit'])->name('edit')->middleware('is_admin');    
    Route::post('/admin/evaluation/gettrainer', [EvaluationController::class, 'gettrainer'])->name('gettrainer')->middleware('is_admin');

    Route::get('/admin/evaluation-report', [EvaluationController::class, 'report'])->name('admin.evaluation.report')->middleware('is_admin');     
    Route::get('/admin/showreport/{id}', [EvaluationController::class, 'showreport'])->name('admin.evaluation.showreport')->middleware('is_admin');     
    
    Route::resource('/admin/evaluationmt', EvaluationMtController::class)->middleware('is_admin'); 
    Route::get('/admin/evaluationmt/form/{id}', [EvaluationMtController::class, 'show'])->name('show')->middleware('is_admin'); 
    Route::post('/admin/evaluationmt/formstore', [EvaluationMtController::class, 'formstore'])->name('formstore')->middleware('is_admin'); 
    
    Route::post('personal', [HomeController::class, 'personal'])->name('personal');
    Route::post('photo', [HomeController::class, 'photo'])->name('photo');
    Route::post('education', [HomeController::class, 'education'])->name('education');
    Route::post('language', [HomeController::class, 'language'])->name('language');
    Route::post('family', [HomeController::class, 'family'])->name('family');
    Route::post('emergency', [HomeController::class, 'emergency'])->name('emergency');
    Route::post('experience', [HomeController::class, 'experience'])->name('experience');
    Route::post('question', [HomeController::class, 'question'])->name('question');
    Route::post('/dashboard/deleteEducation', [HomeController::class, 'deleteEducation'])->name('dashboard.deleteEducation');
    Route::post('/dashboard/deleteLanguage', [HomeController::class, 'deleteLanguage'])->name('dashboard.deleteLanguage');
    Route::post('/dashboard/deleteFamily', [HomeController::class, 'deleteFamily'])->name('dashboard.deleteFamily');
    Route::post('/dashboard/deleteEmergancy', [HomeController::class, 'deleteEmergancy'])->name('dashboard.deleteEmergancy');
    Route::post('/dashboard/deleteExperience', [HomeController::class, 'deleteExperience'])->name('dashboard.deleteExperience');
    Route::resource('/admin/grouptest', TsGroupTestController::class)->middleware('is_admin');
    Route::resource('/admin/peserta', TsPesertaController::class)->middleware('is_admin');
    Route::get('/admin/peserta/view/{id}', [TsPesertaController::class, 'show'])->name('show')->middleware('is_admin');
    Route::post('/admin/peserta/mtreport', [TsPesertaController::class, 'mtreport'])->name('mtreport')->middleware('is_admin');
    Route::get('/admin/peserta/cetakpdf/{id}', [TsPesertaController::class, 'cetakpdf'])->name('admin.cetakpdf')->middleware('is_admin');
    Route::post('/admin/peserta/regeneratepass', [TsPesertaController::class, 'regeneratepass'])->name('regeneratepass');

    Route::resource('/admin/datatest', TsTestHeaderController::class)->middleware('is_admin');
    Route::post('/admin/datatest/loadtabletest', [TsTestHeaderController::class, 'loadtabletest'])->name('loadtabletest')->middleware('is_admin');
    Route::post('/admin/datatest/resettest', [TsTestHeaderController::class, 'resettest'])->name('admin.resettest')->middleware('is_admin');
    Route::post('/admin/datatest/getpesertatest', [TsTestHeaderController::class, 'getpesertatest'])->name('getpesertatest')->middleware('is_admin');
    Route::post('/admin/datatest/getresume', [TsTestHeaderController::class, 'getresume'])->name('admin.getresume')->middleware('is_admin');
    Route::post('/admin/datatest/saveresume', [TsTestHeaderController::class, 'saveresume'])->name('admin.saveresume')->middleware('is_admin');
    Route::get('/admin/datatest/cetakpdf/{id}', [TsTestHeaderController::class, 'cetakpdf'])->name('admin.cetakpdf')->middleware('is_admin');
    Route::get('/admin/datatest/exportExcel/{id}', [TsTestHeaderController::class, 'exportExcel'])->name('exportExcel')->middleware('is_admin');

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
    Route::get('/admin/datatestgroup/listUserByPlant/{id}', [TsTestHeaderGroupController::class, 'listUserByPlant'])->name('listUserByPlant')->middleware('is_admin');
    Route::post('/admin/datatestgroup/updatePeserta', [TsTestHeaderGroupController::class, 'updatePeserta'])->name('updatePeserta')->middleware('is_admin');
    // Route::get('/admin/datatestgroup/exportExcel/{id}', [TsTestHeaderGroupController::class, 'exportExcel'])->name('exportExcel')->middleware('is_admin');

    // route mt 
    Route::resource('/admin/pesertamt', MtPesertaController::class)->middleware('is_admin');
    
    Route::resource('/admin/mtsoal', MtQuestionController::class)->middleware('is_admin');
    Route::get('/admin/mtsoal/soal/{id}', [MtQuestionController::class, 'soal'])->name('soal')->middleware('is_admin');
    
    Route::post('/admin/mtsoal/soalmtsave', [MtQuestionController::class, 'soalmtsave'])->name('admin.soalmtsave')->middleware('is_admin');
    Route::post('/admin/mtsoal/savebobot', [MtQuestionController::class, 'savebobot'])->name('admin.savebobot')->middleware('is_admin');
    Route::post('/admin/mtsoal/detailmtsoal', [MtQuestionController::class, 'detailmtsoal'])->name('admin.detailmtsoal')->middleware('is_admin');
    Route::post('/admin/mtsoal/deletemtsoal', [MtQuestionController::class, 'deletemtsoal'])->name('admin.deletemtsoal')->middleware('is_admin');

    Route::post('/admin/mtsoal/soalmtsaveesay', [MtQuestionController::class, 'soalmtsaveesay'])->name('admin.soalmtsaveesay')->middleware('is_admin');
    Route::post('/admin/mtsoal/deletedetailsoal', [MtQuestionController::class, 'deletedetailsoal'])->name('admin.deletedetailsoal')->middleware('is_admin');

    Route::resource('/admin/mttest', MtTestHeaderController::class)->middleware('is_admin');
    Route::post('/admin/mttest/getpesertatest', [MtTestHeaderController::class, 'getpesertatest'])->name('getpesertatest')->middleware('is_admin');

    // monitoring 
    Route::resource('/admin/monitoringmt', MonitoringMtController::class)->middleware('is_admin');
    Route::get('/admin/monitoringmt/showanswer/{id}', [MonitoringMtController::class, 'showanswer'])->name('admin.showanswer')->middleware('is_admin');
    Route::post('/admin/monitoringmt/store', [MonitoringMtController::class, 'store'])->name('admin.store')->middleware('is_admin');    

    Route::resource('/admin/testhistory', TsTestHistoryController::class)->middleware('is_admin');
    Route::post('/admin/testhistory/gethistory', [TsTestHistoryController::class, 'gethistory'])->name('admin.gethistory')->middleware('is_admin');
    Route::get('/admin/testhistory/exportPdf/{ktp}', [TsTestHistoryController::class, 'exportPdf'])->name('admin.exportPdf')->middleware('is_admin');

    Route::resource('/admin/users', UserController::class)->middleware('is_admin');

    Route::resource('/admin/usermanual', TsUserManualController::class)->middleware('is_admin');
});