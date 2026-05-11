<?php

use Illuminate\Http\Request;



Route::group([
    'as' => 'api.calendar.',
    'prefix' => 'calendar'
], function ($router) {
   
    
    Route::middleware(['auth.both:api'])->group(function () {

        Orion::resource('calendar', 'Api\CalendarController',['only' => ['index', 'show', 'search']]);
        

    });


    Route::middleware(['auth:api'])->group(function () {

        Orion::resource('calendar', 'Api\CalendarController',['except' => ['index', 'show', 'search']]); 
        
    });



        

});