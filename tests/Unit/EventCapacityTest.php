<?php

namespace Tests\Unit;

use App\Models\Event;
use PHPUnit\Framework\TestCase;

/** Testy výpočtu kapacity bez databáze. */
class EventCapacityTest extends TestCase
{
    /** Akce s předem daným počtem registrací, bez dotazu do databáze. */
    private function event(int $capacity, int $registered): Event
    {
        $event = new Event(['capacity' => $capacity, 'published' => true]);
        $event->registrations_count = $registered;

        return $event;
    }

    public function test_remaining_capacity_is_capacity_minus_registrations(): void
    {
        $this->assertSame(7, $this->event(10, 3)->remainingCapacity());
    }

    public function test_event_is_full_when_capacity_is_reached(): void
    {
        $this->assertTrue($this->event(2, 2)->isFull());
        $this->assertFalse($this->event(2, 1)->isFull());
    }

    public function test_remaining_capacity_never_goes_negative(): void
    {
        $this->assertSame(0, $this->event(2, 5)->remainingCapacity());
    }
}
