<?php

namespace Modules\Calendar\Http\Requests;

use Orion\Http\Requests\Request;

class CalendarRequest extends Request
{

    /**
     * Validation rules for storing a calendar
     */
    public function storeRules(): array
    {


        if ($this->has('events')) {

            return [
                'events' => 'required|array',
                'events.*.uid' => 'sometimes|string|max:100',
                'events.*.title' => 'required|string|max:255',
                'events.*.description' => 'nullable|string',
                'events.*.available.from' => 'required|date',
                'events.*.available.to' => 'nullable|date|after_or_equal:events.*.available.from',
                'events.*.active' => 'sometimes|int',
                'events.*.link' => 'nullable|string',
            ];

        }


        return [
            'uid' => 'sometimes|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'available.from' => 'required|date',
            'available.to' => 'nullable|date|after_or_equal:available.from',
            'active' => 'sometimes|int',
            'link' => 'nullable|string',
        ];

    }

    /**
     * Validation rules for updating a calendar
     */
    public function updateRules(): array
    {

        if ($this->has('events')) {

            return [
                'events' => 'required|array',
                'events.*.uid' => 'sometimes|string|max:100',
                'events.*.title' => 'required|string|max:255',
                'events.*.description' => 'nullable|string',
                'events.*.available.from' => 'required|date',
                'events.*.available.to' => 'nullable|date|after_or_equal:events.*.available.from',
                'events.*.active' => 'required|int',
                'events.*.link' => 'nullable|string',
            ];

        }


        return [
            'uid' => 'sometimes|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'available.from' => 'required|date',
            'available.to' => 'nullable|date|after_or_equal:available.from',
            'active' => 'required|int',
            'link' => 'nullable|string',
        ];

        
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            // Single calendar
            'title.required' => 'Kalenderens titel er påkrævet.',
            'title.string' => 'Titlen skal være tekst.',
            'title.max' => 'Titlen må højst være 255 tegn.',

            'description.string' => 'Beskrivelsen skal være tekst.',

            'available.from.required' => 'Startdatoen er påkrævet.',
            'available.from.date' => 'Startdatoen skal være en gyldig dato.',

            'available.to.date' => 'Slutdatoen skal være en gyldig dato.',
            'available.to.after_or_equal' => 'Slutdatoen skal være efter eller lig med startdatoen.',

            'active.required' => 'Aktiv-feltet er påkrævet.',
            'active.boolean' => 'Aktiv-feltet skal være enten sandt eller falsk.',

            'link.url' => 'Linket skal være en gyldig URL.',

            // Events
            'events.required' => 'Der skal være mindst én begivenhed.',
            'events.array' => 'Events skal være et array.',
            'events.*.title.required' => 'Titel på begivenheden er påkrævet.',
            'events.*.title.string' => 'Titel på begivenheden skal være tekst.',
            'events.*.title.max' => 'Titel på begivenheden må højst være 255 tegn.',
            'events.*.description.string' => 'Beskrivelse på begivenheden skal være tekst.',
            'events.*.available.from.required' => 'Startdatoen for begivenheden er påkrævet.',
            'events.*.available.from.date' => 'Startdatoen skal være en gyldig dato.',
            'events.*.available.to.date' => 'Slutdatoen skal være en gyldig dato.',
            'events.*.available.to.after_or_equal' => 'Slutdatoen skal være efter eller lig med startdatoen.',
            'events.*.active.boolean' => 'Aktiv-feltet skal være enten sandt eller falsk.',
            'events.*.link.url' => 'Linket skal være en gyldig URL.',
        ];
    }
}
