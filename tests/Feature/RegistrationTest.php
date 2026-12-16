<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy registrace: viditelnost akce, duplicita e-mailu a kapacita. */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_register_for_public_event(): void
    {
        $event = Event::factory()->create(['capacity' => 5]);

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ])->assertRedirect(route('events.show', $event))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ]);
        $this->assertNotNull(Registration::first()->registered_at);
    }

    public function test_cannot_register_for_unpublished_event(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ])->assertNotFound();

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_cannot_register_for_past_event(): void
    {
        $event = Event::factory()->past()->create();

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ])->assertNotFound();

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_same_email_cannot_register_twice_for_one_event(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);
        Registration::factory()->for($event)->create(['email' => 'jan@example.com']);

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            // Jiná velikost písmen a mezera navíc – stále stejný e-mail.
            'email' => 'JAN@example.com ',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_same_email_can_register_for_different_events(): void
    {
        $other = Event::factory()->create();
        Registration::factory()->for($other)->create(['email' => 'jan@example.com']);
        $event = Event::factory()->create();

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_cannot_register_when_capacity_is_full(): void
    {
        $event = Event::factory()->create(['capacity' => 2]);
        Registration::factory(2)->for($event)->create();

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ])->assertSessionHasErrors('capacity');

        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_full_event_detail_shows_closed_registration(): void
    {
        $event = Event::factory()->create(['capacity' => 1]);
        Registration::factory()->for($event)->create();

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('registrace je uzavřena')
            ->assertDontSee('Registrovat se');
    }

    public function test_registration_requires_valid_email_and_name(): void
    {
        $event = Event::factory()->create();

        $this->post(route('registrations.store', $event), [
            'name' => '',
            'email' => 'neplatny-email',
        ])->assertSessionHasErrors(['name', 'email']);

        $this->assertDatabaseCount('registrations', 0);
    }
}
