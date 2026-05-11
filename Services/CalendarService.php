<?php

namespace Modules\Calendar\Services;

use Modules\Calendar\Models\Calendar;

class CalendarService
{


    public function create(array $data)
    {

        // Hent de fyldbare felter
        $fillable = $this->getFillable();
        
        if(!isset($data['user_id'])){ $data['user_id'] = auth()->id(); }

        // Brug firstOrCreate for at finde eller oprette en kalender
        $calendar = Calendar::create(
            collect($data)->only($fillable)->toArray()  // Exclude uid if it's part of the data to create
        );

        // Sørg for at opdatere 'from' og 'to' korrekt
        return $calendar->set_available([
            'from' => $data["available"]['from'] ?? null,
            'to' => $data["available"]['to'] ?? null,
        ]);

    }


    public function update(Calendar $calendar, array $data): Calendar
    {

        $calendar->set_available([
            'from' => $data["available"]['from'] ?? null,
            'to' => $data["available"]['to'] ?? null,
        ]);


        $calendar->update($data);


        return $calendar->refresh()->load('available');

    }


    public function delete(Calendar $calendar): bool
    {

        // Hvis der er afhængigheder, du skal rydde op i, gøres det her før delete()
        return $calendar->delete();

    }


    public function getFillable(){

        return (new Calendar())->getFillable();

    }
    
  

}
