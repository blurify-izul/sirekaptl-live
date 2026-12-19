<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SplpController;
use App\Http\Controllers\CaptchaController;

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
Route::middleware(['auth', \App\Http\Middleware\RequireAdmin::class])->group(function () {
    Route::get('/clear-cache', function() {
        $exitCode = Artisan::call('config:cache');
        return 'DONE'; //Return anything
    });
    // clear route cache
    Route::get('/clear-route-cache', function () {
        Artisan::call('route:cache');
        return 'Routes cache has clear successfully !';
    });
    //clear config cache
    Route::get('/clear-config-cache', function () {
        Artisan::call('config:cache');
        return 'Config cache has clear successfully !';
    });
    // clear application cache
    Route::get('/clear-app-cache', function () {
        Artisan::call('cache:clear');
        return 'Application cache has clear successfully!';
    });
    
    // clear view cache
    Route::get('/clear-view-cache', function () {
        Artisan::call('view:clear');
        return 'View cache has clear successfully!';
    });
});

Route::get('/captcha-test', [CaptchaController::class, 'index'])
    ->name('captcha.index');

Route::post('/captcha-verify', [CaptchaController::class, 'verify'])
    ->name('captcha.verify');


Route::get('kirim-email','MailController@index');
Route::get('buka-tiket','HomeController@bukaTiket');
Route::middleware(['auth', \App\Http\Middleware\ReportAccess::class])->group(function () {
Route::get('report-rekap-siptl','ReportingController@reportSIPTL')->middleware('auth');
Route::get('report-rekap-rekomendasi/{nilai_dari?}/{nilai_hingga?}','ReportingController@reportRekapRekomendasi')->middleware('auth');
Route::get('report-rekap-status/{tahun_dari?}/{tahun_hingga?}','ReportingController@reportRekapStatus')->middleware(['auth', \App\Http\Middleware\RequireAdmin::class]);
Route::get('report-rekap-status-dashboard','ReportingController@reportRekapStatusDashboard')->middleware('auth');
Route::get('report-rekap-status-satker/{id_unor?}/{tahun_dari?}/{tahun_hingga?}','ReportingController@reportRekapStatusPerSatker')->middleware('auth');
Route::get('report-rekap-tl','ReportingController@reportRekapTL')->middleware('auth');
});
Route::post('authenticate', 'Auth\LoginController@authenticate');
Route::get('lhp-search', 'TypeHeadController@NomorLHPSearch');    
Route::get('faq', function(){
    return view('template.viewFAQ');
});
Route::get('check-session', function(){
    if(session()->exists('user')){
        return 1;
    }
    else{
        return 0;
    }
});
Route::get('/reload-captcha', [App\Http\Controllers\Auth\LoginController::class, 'reloadCaptcha']);
Route::group(['middleware'=>['auth']], function () {

    require_once "entry.php";
    Route::middleware(\App\Http\Middleware\ReportAccess::class)->group(function () {
        require "report.php";
    });
    Route::post('audit-action', 'AccessLogController@action')->middleware('throttle:60,1');    

});

Route::get('/unit-pegawai/{nip}', [SplpController::class, 'unitPegawai']);
Route::get('/data-pegawai/{nip}', [SplpController::class, 'dataPegawai']);

Auth::routes();
