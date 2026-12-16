<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventCatalogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $events = Event::publiclyVisible()
            ->inMonth($filters['month'] ?? null)
            ->atLocation($filters['location'] ?? null)
            ->withCount('registrations')
            ->orderBy('starts_at')
            ->paginate(12)
            ->withQueryString();

        $locations = Event::publiclyVisible()->distinct()->orderBy('location')->pluck('location');

        return view('events.index', compact('events', 'locations', 'filters'));
    }

    public function show(Event $event)
    {
        abort_unless($event->isPubliclyVisible(), 404);

        $event->loadCount('registrations');

        return view('events.show', compact('event'));
    }
}
