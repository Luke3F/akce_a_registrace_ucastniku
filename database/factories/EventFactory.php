<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /** Výchozí stav: publikovaná akce v příštích šesti měsících. */
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement(['Koncert', 'Přednáška', 'Workshop', 'Divadlo', 'Výstava', 'Festival'])
                .' '.fake()->words(2, true),
            'location' => fake()->randomElement(['Praha', 'Brno', 'Ostrava', 'Plzeň', 'Olomouc']),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+6 months')->setTime(fake()->numberBetween(9, 20), 0),
            'capacity' => fake()->numberBetween(5, 100),
            'published' => true,
        ];
    }

    /** Nepublikovaná akce. */
    public function unpublished(): static
    {
        return $this->state(['published' => false]);
    }

    /** Akce, která už proběhla. */
    public function past(): static
    {
        return $this->state(fn () => ['starts_at' => fake()->dateTimeBetween('-6 months', '-1 day')]);
    }
}
