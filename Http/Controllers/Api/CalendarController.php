<?php

namespace Modules\Calendar\Http\Controllers\Api;

use App\Http\Controllers\OrionBaseController;
use Modules\Calendar\Models\Calendar;
use Modules\Calendar\Http\Requests\CalendarRequest; // Import request filen
use Modules\Calendar\Services\CalendarService;
use Orion\Http\Requests\Request;


class CalendarController extends OrionBaseController {
    

    protected $model = Calendar::class;

    protected $request = CalendarRequest::class; // Sæt request filen her

    protected $alwaysIncludes = [
        "available"
    ];



    public function store(Request $req)
    {
        
        return Calendar::create( $req->validated() + [ 
            'user_id' => $req->user_id ?? $req->user()->id   
        ])->load($this->alwaysIncludes);

    }


    public function update(Request $req, ...$args)
    {

        return Calendar::findOrFail($args[0])
        ->update( $req->validated() );

    }





}
