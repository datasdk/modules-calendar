<?php

namespace Modules\Calendar\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Calendar\Models\Calendar;
use App\Models\User;

class CalendarFactory extends Factory
{
    protected $model = Calendar::class;

    public function definition()
    {
        return [
            'name'        => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'active'      => $this->faker->boolean,
            'user_id'     => User::factory(), // Opret en ny bruger for hvert kalenderobjekt
            'link'        => $this->faker->url,
        ];
    }

    /**
     * Opret en aktiv kalender.
     */
    public function active()
    {
        return $this->state(fn (array $attributes) => ['active' => true]);
    }

    /**
     * Opret en inaktiv kalender.
     */
    public function inactive()
    {
        return $this->state(fn (array $attributes) => ['active' => false]);
    }
}
