<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

/** Registrace návštěvníků na akce. */
class RegistrationController extends Controller
{
    /** Uloží registraci, pokud je na akci ještě volné místo. */
    public function store(RegistrationRequest $request, Event $event)
    {
        abort_unless($event->isPubliclyVisible(), 404);

        $registered = DB::transaction(function () use ($request, $event) {
            // Zamknout řádek akce, aby dvě souběžné registrace nepřekročily kapacitu.
            $locked = Event::whereKey($event->id)->lockForUpdate()->first();

            if ($locked->registrations()->count() >= $locked->capacity) {
                return false;
            }

            $locked->registrations()->create($request->validated() + ['registered_at' => now()]);

            return true;
        });

        if (! $registered) {
            return back()
                ->withInput()
                ->withErrors(['capacity' => 'Kapacita akce je naplněna, registrace je uzavřena.']);
        }

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Registrace proběhla úspěšně. Těšíme se na vás!');
    }
}
