<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy správy akcí a validace formuláře. */
class AdminEventTest extends TestCase
{
    use RefreshDatabase;

    /** Platná data formuláře; jednotlivá pole lze přepsat. */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Jarní koncert',
            'location' => 'Praha',
            'starts_at' => now()->addMonth()->format('Y-m-d\TH:i'),
            'capacity' => 50,
            'published' => '1',
        ], $overrides);
    }

    public function test_admin_pages_render(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->get(route('admin.events.index'))->assertOk()->assertSee($event->title);
        $this->get(route('admin.events.create'))->assertOk();
        $this->get(route('admin.events.show', $event))->assertOk();
        $this->get(route('admin.events.edit', $event))->assertOk();
    }

    public function test_event_can_be_created(): void
    {
        $this->post(route('admin.events.store'), $this->validData())
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('events', ['title' => 'Jarní koncert', 'capacity' => 50, 'published' => true]);
    }

    public function test_unchecked_published_means_unpublished(): void
    {
        $data = $this->validData();
        unset($data['published']);

        $this->post(route('admin.events.store'), $data)->assertSessionHasNoErrors();

        $this->assertFalse(Event::first()->published);
    }

    public function test_title_and_location_are_required(): void
    {
        $this->post(route('admin.events.store'), $this->validData(['title' => '', 'location' => '']))
            ->assertSessionHasErrors(['title', 'location']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_capacity_must_be_at_least_one(): void
    {
        $this->post(route('admin.events.store'), $this->validData(['capacity' => 0]))
            ->assertSessionHasErrors('capacity');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_event_can_be_updated(): void
    {
        $event = Event::factory()->create();

        $this->put(route('admin.events.update', $event), $this->validData(['title' => 'Nový název']))
            ->assertRedirect(route('admin.events.show', $event));

        $this->assertSame('Nový název', $event->fresh()->title);
    }

    public function test_capacity_cannot_drop_below_registered_count(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);
        Registration::factory(4)->for($event)->create();

        $this->put(route('admin.events.update', $event), $this->validData(['capacity' => 3]))
            ->assertSessionHasErrors('capacity');

        $this->assertSame(10, $event->fresh()->capacity);
    }

    public function test_event_can_be_deleted_with_registrations(): void
    {
        $event = Event::factory()->hasRegistrations(2)->create();

        $this->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseCount('events', 0);
        $this->assertDatabaseCount('registrations', 0);
    }
}
