<?php

namespace Modules\Calendar\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Calendar\Models\Calendar;
use Modules\Calendar\Http\Requests\CalendarRequest; // Request fil
use Modules\Calendar\Services\CalendarService;
use Orion\Http\Requests\Request;
use App\Http\Controllers\OrionBaseController;


class CalendarController extends OrionBaseController
{


    protected $model = Calendar::class;
    protected $request = CalendarRequest::class; // Sæt request filen her

    
    /**
     * Liste over kalenderaftaler
     */
    public function index(Request $request)
    {
 
        return view('calendar::index');
    }

    /**
     * Vis form til oprettelse
     */
    public function create(Request $request)
    {
        return view('calendar::create');
    }

    /**
     * Gem ny aftale
     */
    public function store(Request $request)
    {


        app(CalendarService::class)->create($request->validated());

        return redirect()->route('calendar.index')
                         ->with('success', 'Kalenderpost oprettet.');
    }

    /**
     * Vis aftale
     */
    public function show(Request $request, ...$args)
    {
        $calendar = Calendar::findOrFail($args[0]);
        return view('calendar::show', compact('calendar'));
    }

    /**
     * Rediger aftale
     */
    public function edit(Request $request, ...$args)
    {
        $calendar = Calendar::findOrFail($args[0]);
        return view('calendar::edit', compact('calendar'));
    }

    /**
     * Opdater aftale
     */
    public function update(Request $request, ...$args)
    {
        $calendar = Calendar::findOrFail($args[0]);

        app(CalendarService::class)->update($calendar, $request->validated());

        return redirect()->route('calendar.index')
                         ->with('success', 'Kalenderpost opdateret.');
    }

    /**
     * Slet aftale
     */
    public function destroy(Request $request, ...$args)
    {
        $calendar = Calendar::findOrFail($args[0]);

        app(CalendarService::class)->delete($calendar);

        return redirect()->route('calendar::index')
                         ->with('success', 'Kalenderpost slettet.');
    }
}
