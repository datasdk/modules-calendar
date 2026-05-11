<?php

namespace Modules\Calendar\Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Calendar\Models\Calendar;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Schema;



class CalendarApiTest extends TestCase{

    use DatabaseMigrations;

 
    public function test_database_connection()
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasTable('calendars'));
    }
    /**
     * Test at en autentificeret bruger kan tilgå calendar.calendar.index.
     * Denne rute er beskyttet af middleware 'auth.both:api'.
     */
    public function test_authenticated_user_can_access_calendar_index()
    {
        
        $user = $this->createUser();

        $response = $this->actingAs($user)->getJson(route('api.calendar.calendar.index'));

        $response->assertStatus(200);
        
        // Yderligere asserter kan tilføjes for at teste responsens struktur
    }

    /**
     * Test at POST anmodningen til calendar.calendar.store kræver autentificering.
     */
    public function test_calendar_store_requires_authentication()
    {

        // Uautoriseret anmodning – forvent 401 Unauthorized
        $response = $this->postJson(route('api.calendar.calendar.store'), []);
        $response->assertStatus(401);
    }

    /**
     * Test at en autentificeret bruger kan oprette en ny kalender.
     * Denne rute er beskyttet af middleware 'auth:api'.
     */
    public function test_authenticated_user_can_create_calendar()
    {
        $user = $this->createUser();

        $data = [
            'title'        => 'Ny Kalender',
            'description' => 'Beskrivelse af ny kalender',
            'active'      => true,
            'user_id'     => $user->id,
            'link'        => 'http://example.com',
            'available'   => [
                'from'        => '2025-04-01 10:00:00',
                'to'          => '2025-04-01 12:00:00' 
            ]
            
        ];

        $response = $this->actingAs($user)->postJson(route('api.calendar.calendar.store'), $data);
        // Forvent at oprettelsen lykkes – typisk med status 201 Created
        $response->assertStatus(201);

    }

    /**
     * Test at en autentificeret bruger kan opdatere en eksisterende kalender.
     */
    public function test_authenticated_user_can_update_calendar()
    {
        
        $user = $this->createUser();


        // Opret en kalenderpost i databasen
        $calendar = Calendar::create([
            'title'        => 'Gammel Navn',
            'description' => 'Gammel Beskrivelse',
            'active'      => false,
            'user_id'     => $user->id,
            'link'        => 'http://example.com',
            'available'   => [
                'from'        => '2025-04-01 08:00:00',
                'to'          => '2025-04-01 09:00:00'
            ]
            
        ]);

        $updateData = [
            'title'        => 'Nyt Navn',
            'description' => 'Ny Beskrivelse',
            'active'      => true,
            'user_id'     => $user->id,
            'link'        => 'http://newexample.com',
            'available'   => [
                'from'        => '2025-04-01 10:00:00',
                'to'          => '2025-04-01 11:00:00'
            ]
            
        ];

        $response = $this->actingAs($user)->putJson(route('api.calendar.calendar.update', $calendar->id), $updateData);
        $response->assertStatus(200);

       
    }

    /**
     * Ekstra test: Test af show-ruten, der skal vise en enkelt kalenderpost.
     */
    public function test_authenticated_user_can_view_calendar()
    {
       
        $user = $this->createUser();

        $calendar = Calendar::create([
            'title'        => 'Vis Kalender',
            'description' => 'Test visning',
            'active'      => true,
            'user_id'     => $user->id,
            'link'        => 'http://example.com',
            'available'   => [
                'from'        => '2025-04-01 10:00:00',
                'to'          => '2025-04-01 12:00:00'
            ]
            
        ]);

        $response = $this->actingAs($user)->getJson(route('api.calendar.calendar.show', $calendar->id));
        $response->assertStatus(200);

    }
}
