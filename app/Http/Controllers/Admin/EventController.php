<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;

/** Správa akcí (CRUD) v administraci. */
class EventController extends Controller
{
    /** Stránkovaný seznam všech akcí včetně nepublikovaných. */
    public function index()
    {
        $events = Event::withCount('registrations')
            ->orderByDesc('starts_at')
            ->paginate(15);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        // Prázdný model, aby formulář mohl být společný s úpravou.
        return view('admin.events.create', ['event' => new Event(['capacity' => 10])]);
    }

    public function store(EventRequest $request)
    {
        $event = Event::create($request->validated());

        return redirect()->route('admin.events.show', $event)->with('status', 'Akce byla vytvořena.');
    }

    /** Detail akce se seznamem registrovaných účastníků. */
    public function show(Event $event)
    {
        $event->loadCount('registrations');
        $registrations = $event->registrations()->orderBy('registered_at')->get();

        return view('admin.events.show', compact('event', 'registrations'));
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return redirect()->route('admin.events.show', $event)->with('status', 'Akce byla uložena.');
    }

    /** Smaže akci; registrace odstraní databáze kaskádově. */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Akce byla smazána.');
    }
}
