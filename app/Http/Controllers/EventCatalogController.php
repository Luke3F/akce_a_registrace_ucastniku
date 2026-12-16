<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

/** Veřejný katalog akcí. */
class EventCatalogController extends Controller
{
    /** Seznam budoucích akcí s filtrem podle měsíce a místa. */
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

        // Nabídka míst do filtru – jen z veřejně viditelných akcí.
        $locations = Event::publiclyVisible()->distinct()->orderBy('location')->pluck('location');

        return view('events.index', compact('events', 'locations', 'filters'));
    }

    public function show(Event $event)
    {
        // Nepublikovaná nebo proběhlá akce se tváří, jako by neexistovala.
        abort_unless($event->isPubliclyVisible(), 404);

        $event->loadCount('registrations');

        return view('events.show', compact('event'));
    }
}
