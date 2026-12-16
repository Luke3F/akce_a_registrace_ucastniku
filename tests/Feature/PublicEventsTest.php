<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy veřejného seznamu, filtrů a detailu akce. */
class PublicEventsTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_shows_only_published_future_events(): void
    {
        Event::factory()->create(['title' => 'Budoucí veřejná']);
        Event::factory()->unpublished()->create(['title' => 'Tajná akce']);
        Event::factory()->past()->create(['title' => 'Proběhlá akce']);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Budoucí veřejná')
            ->assertDontSee('Tajná akce')
            ->assertDontSee('Proběhlá akce');
    }

    public function test_unpublished_event_detail_is_not_accessible(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_past_event_detail_is_not_accessible(): void
    {
        $event = Event::factory()->past()->create();

        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_detail_shows_remaining_capacity(): void
    {
        $event = Event::factory()->hasRegistrations(3)->create(['capacity' => 10]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Zbývá míst')
            ->assertSeeInOrder(['data-testid="remaining"', '7'], false);
    }

    public function test_list_can_be_filtered_by_month(): void
    {
        $year = now()->year + 1;
        Event::factory()->create(['title' => 'Březnová akce', 'starts_at' => "$year-03-15 18:00"]);
        Event::factory()->create(['title' => 'Květnová akce', 'starts_at' => "$year-05-15 18:00"]);

        $this->get(route('events.index', ['month' => "$year-03"]))
            ->assertOk()
            ->assertSee('Březnová akce')
            ->assertDontSee('Květnová akce');
    }

    public function test_list_can_be_filtered_by_location(): void
    {
        Event::factory()->create(['title' => 'Akce v Brně', 'location' => 'Brno']);
        Event::factory()->create(['title' => 'Akce v Praze', 'location' => 'Praha']);

        $this->get(route('events.index', ['location' => 'Brno']))
            ->assertOk()
            ->assertSee('Akce v Brně')
            ->assertDontSee('Akce v Praze');
    }

    public function test_invalid_month_filter_is_rejected(): void
    {
        $this->get(route('events.index', ['month' => 'nesmysl']))
            ->assertSessionHasErrors('month');
    }
}
