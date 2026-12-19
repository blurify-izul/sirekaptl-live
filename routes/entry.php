<?php
Route::get('/', 'HomeController@mainDashboard');
Route::get('/home', 'HomeController@mainDashboard');
Route::get('autosearch-activity', 'TypeHeadController@activitySearch');

Route::get('browse-satker', ['uses' => 'SatkerController@browse', 'as' => 'browse-satker.index']);

Route::get('level0', ['uses' => 'Level0Controller@index', 'as' => 'level0.index']);
Route::get('level0-form/{id}', 'Level0Controller@form'); 
Route::post('level0-save', 'Level0Controller@save');
Route::get('level0-return/{id}', 'Level0Controller@formReturn'); 
Route::post('level0-return-save', 'Level0Controller@saveReturn');

Route::get('tl-form/{id}/{satker}/{id_tl?}', 'TindakLanjutController@formUpdateTL')->middleware(\App\Http\Middleware\RequireFullAccess::class);
Route::get('tl-riwayat/{id}/{satker}', 'TindakLanjutController@formRiwayatTL'); 
Route::get('list-tl/{id}/{satker}', 'TindakLanjutController@formRiwayatTL');
Route::post('tl-save', 'TindakLanjutController@save')->middleware(\App\Http\Middleware\RequireFullAccess::class);
Route::get('tl-return/{id}', 'TindakLanjutController@formReturn'); 
Route::post('tl-return-save', 'TindakLanjutController@saveReturn');
Route::get('delete-setoran/{id}', 'TindakLanjutController@deleteSetoran')->middleware(\App\Http\Middleware\RequireFullAccess::class);

Route::get('monitoring-unor-baru', ['uses' => 'TindakLanjutController@UnorMonitoringBaru', 'as' => 'monitoring-unor-baru.index']);
Route::get('monitoring-unor-belum', ['uses' => 'TindakLanjutController@UnorMonitoringBelumMemadai', 'as' => 'monitoring-unor-belum.index']);
Route::get('monitoring-unor-sudah', ['uses' => 'TindakLanjutController@UnorMonitoringSudahMemadai', 'as' => 'monitoring-unor-sudah.index']);

Route::get('permohonan-uki', ['uses' => 'FungsiUnorController@validasiUKI', 'as' => 'permohonan-uki.index']);
Route::get('permohonan-uki-form/{id}', 'FungsiUnorController@permohonanUKI'); 
Route::post('permohonan-uki-save', 'FungsiUnorController@permohonanUKISave');

Route::get('permohonan-itjen', ['uses' => 'FungsiUnorController@verifikasiITJEN', 'as' => 'permohonan-itjen.index']);
Route::get('permohonan-itjen-form/{id}', 'FungsiUnorController@permohonanITJEN'); 
Route::post('permohonan-itjen-save', 'FungsiUnorController@permohonanITJENSave');

Route::get('proses-validasi-uki', ['uses' => 'ValidasiUKIController@index', 'as' => 'proses-validasi-uki.index']);
Route::get('proses-validasi-uki-form/{id}', 'ValidasiUKIController@formValidasiTL'); 
Route::post('proses-validasi-uki-save', 'ValidasiUKIController@save');
Route::get('print-validasi-uki', ['uses' => 'ValidasiUKIController@prntValidasi', 'as' => 'print-validasi-uki.index']);

Route::get('proses-verifikasi-itjen', ['uses' => 'VerifikasitjenController@index', 'as' => 'proses-verifikasi-itjen.index']);
Route::get('proses-verifikasi-itjen-form/{id}', 'VerifikasitjenController@formValidasiTL'); 
Route::post('proses-verifikasi-itjen-save', 'VerifikasitjenController@save');
Route::get('print-verifikasi-itjen', ['uses' => 'VerifikasitjenController@printVerifikasi', 'as' => 'print-verifikasi-itjen.index']);

Route::get('update-unor', ['uses' => 'StatusUNORController@index', 'as' => 'update-unor.index']);
Route::get('update-unor-form/{id}', 'StatusUNORController@formUpdateUNOR'); 
Route::post('update-unor-save', 'StatusUNORController@save');

//Route::get('update-siptl-form/{id}', 'StatusSIPTLController@formUpdateSIPTL');
//Route::get('load-update-siptl/{idRekomSatker}', 'StatusSIPTLController@loadUpdateStatusSIPTL');

Route::get('detail-tl/{id}', 'TindakLanjutController@detailTL'); 

Route::get('utilitas-user-ganpass', 'UtilitasController@gantiPassword');
Route::post('utilitas-user-savepassword', 'UtilitasController@savePassword');

// disini
Route::get('search-noreff', ['uses' => 'Module1Controller@searchNoReff', 'as' => 'search-noreff.index']);

Route::get('show-list', ['uses' => 'Module1Controller@showListLHP', 'as' => 'show-list.index']);

Route::get('module2', ['uses' => 'Module1Controller@index', 'as' => 'module2.index']);

Route::middleware(\App\Http\Middleware\RequireAdmin::class)->group(function () {
    Route::get('status-tl', ['uses' => 'StatusTLController@index', 'as' => 'status-tl.index']);
    Route::prefix('master/{master}')->where(['master' => 'jabatan|bank'])->group(function () {
        Route::get('/', 'MasterReferensiController@index')->name('referensi.index');
        Route::middleware(\App\Http\Middleware\RequireFullAccess::class)->group(function () {
            Route::get('form/{id?}', 'MasterReferensiController@form')->whereNumber('id');
            Route::post('save', 'MasterReferensiController@save');
            Route::post('delete/{id}', 'MasterReferensiController@delete')->whereNumber('id');
        });
    });

    Route::get('jenis-lhp', ['uses' => 'JenisLHPController@index', 'as' => 'jenis-lhp.index']);
    Route::get('jenis-lhp-form/{id?}', 'JenisLHPController@form');
    Route::post('jenis-lhp-save', 'JenisLHPController@save');
    Route::post('jenis-lhp-checkexist', 'JenisLHPController@checkExist');
    Route::get('jenis-lhp-delete/{id}', 'JenisLHPController@delete');
    Route::get('data-lhp', ['uses' => 'DataLHPController@index', 'as' => 'data-lhp.index']);
    Route::get('data-lhp-form/{id?}', 'DataLHPController@form');
    Route::post('data-lhp-save', 'DataLHPController@save');
    Route::post('data-lhp-import', 'DataLHPController@import');
    Route::post('data-lhp-checkexist', 'DataLHPController@checkExist');
    Route::get('browse-lhp', ['uses' => 'DataLHPController@browse', 'as' => 'browse-lhp.index']);
    Route::get('data-temuan', ['uses' => 'DataTemuanController@index', 'as' => 'data-temuan.index']);
    Route::get('data-temuan-form/{id?}', 'DataTemuanController@form');
    Route::post('data-temuan-save', 'DataTemuanController@save');
    Route::post('data-temuan-checkexist', 'DataTemuanController@checkExist');
    Route::get('data-rekomendasi', ['uses' => 'DataRekomendasiController@index', 'as' => 'data-rekomendasi.index']);
    Route::get('data-rekomendasi-form/{id?}', 'DataRekomendasiController@form');
    Route::post('data-rekomendasi-save', 'DataRekomendasiController@save');
    Route::get('plot-rekom-satker', ['uses' => 'PlotRekomSatkerController@index', 'as' => 'plot-rekom-satker.index']);
    Route::get('plot-rekom-satker-form/{id?}', 'PlotRekomSatkerController@form');
    Route::post('plot-rekom-satker-save', 'PlotRekomSatkerController@save');
    Route::get('import-lhp', 'ImportLHPController@index');
    Route::get('import-lhp/template', 'ImportLHPController@template');
    Route::post('import-lhp/preview', 'ImportLHPController@preview');
    Route::post('import-lhp/process', 'ImportLHPController@process');
    Route::get('jenis-temuan', ['uses' => 'JenisTemuanController@index', 'as' => 'jenis-temuan.index']);
    Route::get('jenis-temuan-form/{id?}', 'JenisTemuanController@form');
    Route::post('jenis-temuan-save', 'JenisTemuanController@save');
    Route::post('jenis-temuan-checkexist', 'JenisTemuanController@checkExist');
    Route::get('jenis-temuan-delete/{id}', 'JenisTemuanController@delete');
    Route::get('tagging-temuan', ['uses' => 'TaggingTemuanController@index', 'as' => 'tagging-temuan.index']);
    Route::get('tagging-temuan-form/{id?}', 'TaggingTemuanController@form');
    Route::post('tagging-temuan-save', 'TaggingTemuanController@save');
    Route::post('tagging-temuan-checkexist', 'TaggingTemuanController@checkExist');
    Route::get('tagging-temuan-delete/{id}', 'TaggingTemuanController@delete');
    Route::get('itjen', ['uses' => 'ITJENController@index', 'as' => 'itjen.index']);
    Route::get('itjen-form/{id?}', 'ITJENController@form');
    Route::post('itjen-save', 'ITJENController@save');
    Route::post('itjen-checkexist', 'ITJENController@checkExist');
    Route::get('itjen-delete/{id}', 'ITJENController@delete');
    Route::get('static-status', ['uses' => 'StaticStatusController@formUpdateStatus', 'as' => 'static-status.index']);
    Route::post('static-status-save', 'StaticStatusController@save');
    Route::get('unor', ['uses' => 'UnorController@index', 'as' => 'unor.index']);
    Route::get('satker', ['uses' => 'SatkerController@index', 'as' => 'satker.index']);
    Route::get('lokasi', ['uses' => 'LokasiController@index', 'as' => 'lokasi.index']);
    Route::get('update-siptl', ['uses' => 'StatusSIPTLController@index', 'as' => 'update-siptl.index']);
    Route::get('update-siptl-form/{id}/{satker}', 'StatusSIPTLController@loadUpdateStatusSIPTL')->middleware(\App\Http\Middleware\RequireFullAccess::class);
    Route::post('update-siptl-save', 'StatusSIPTLController@save')->middleware(\App\Http\Middleware\RequireFullAccess::class);
    Route::get('terupdate-siptl', ['uses' => 'StatusSIPTLController@updated', 'as' => 'terupdate-siptl.index']);
    Route::get('utilitas-user', ['uses' => 'UtilitasController@index', 'as' => 'userlist.index']);
    Route::get('utilitas-user-form/{email?}', 'UtilitasController@form');
    Route::post('utilitas-user/checkexist', 'UtilitasController@checkExist');
    Route::post('utilitas-user-save', 'UtilitasController@save');
    Route::get('utilitas-user-delete/{id}', 'UtilitasController@delete');
    Route::get('log-access', ['uses' => 'AccessLogController@index', 'as' => 'accesslog.index']);
    Route::get('set-tahun', ['uses' => 'UtilitasController@tahunAnggaran', 'as' => 'tahun.index']);
    Route::get('set-tahun-active/{id}', 'UtilitasController@simpanTahunActive');
    Route::get('delete-tahun-active/{id}', 'UtilitasController@deleteTahunActive');
    Route::post('save-tahun', 'UtilitasController@saveTahun');
    Route::get('db-backup', 'UtilitasController@BackupDBAction');
    Route::get('backup-latest', 'UtilitasController@BackupDB');
    Route::get('module1', ['uses' => 'Module2Controller@index', 'as' => 'module1.index']);
    Route::get('show-list-2', ['uses' => 'Module2Controller@showListLHP', 'as' => 'show-list-2.index']);
});
