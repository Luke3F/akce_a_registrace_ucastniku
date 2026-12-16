<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

/** Ukázková data pokrývající všechny stavy akcí. */
class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Publikované budoucí akce s několika registracemi.
        Event::factory(9)->create()->each(function (Event $event) {
            Registration::factory(fake()->numberBetween(0, min(4, $event->capacity - 1)))
                ->for($event)
                ->create();
        });

        // Zaplněná akce – registrace musí být uzavřená.
        $full = Event::factory()->create([
            'title' => 'Vyprodaný workshop',
            'location' => 'Brno',
            'capacity' => 3,
        ]);
        Registration::factory(3)->for($full)->create();

        // Akce, které se ve veřejném seznamu nezobrazí.
        Event::factory(2)->unpublished()->create();
        Event::factory(2)->past()->create();
    }
}
