<?php
Route::group(['prefix' => 'report'], function ()
{
    Route::get('siptl', 'ReportingController@reportSIPTL');
    Route::get('inquiry', 'InquiryController@inquiry');
    Route::get('inquiry-display', 'InquiryController@inquiryDisplay');
    Route::post('inquiry-get-data', 'InquiryController@getDataInquiry');    
    //Route::get('query-irisan', 'ReportingController@reportIrisan');
    
    Route::get('inquiry-irisan', 'IrisanController@inquiry');
    Route::get('irisan-display', 'IrisanController@irisanDisplay');
    Route::post('irisan-get-data', 'IrisanController@getDataIrisan');    
    
});
