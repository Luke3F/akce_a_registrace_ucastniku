@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <p><a href="{{ route('admin.events.index') }}">← Zpět na správu akcí</a></p>

    <div class="page-head">
        <h1>{{ $event->title }}</h1>
        <div class="actions">
            @if ($event->isPubliclyVisible())
                <a href="{{ route('events.show', $event) }}" class="btn btn-secondary">Veřejný detail</a>
            @endif
            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-secondary">Upravit</a>
            {{-- Mazání přes formulář s potvrzením --}}
            <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
                  onsubmit="return confirm('Opravdu smazat akci včetně všech registrací?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Smazat</button>
            </form>
        </div>
    </div>

    <dl class="facts">
        <dt>Místo</dt>
        <dd>{{ $event->location }}</dd>
        <dt>Začátek</dt>
        <dd>{{ $event->starts_at->translatedFormat('l j. F Y, H:i') }}</dd>
        <dt>Publikováno</dt>
        <dd>{{ $event->published ? 'Ano' : 'Ne' }}</dd>
        <dt>Obsazenost</dt>
        <dd>{{ $event->registrations_count }} / {{ $event->capacity }} (zbývá {{ $event->remainingCapacity() }})</dd>
    </dl>

    {{-- Seznam přihlášených účastníků --}}
    <h2>Registrace ({{ $registrations->count() }})</h2>

    @if ($registrations->isEmpty())
        <p class="empty">Zatím se nikdo neregistroval.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Jméno</th><th>E-mail</th><th>Registrováno</th></tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <tr>
                            <td>{{ $registration->name }}</td>
                            <td>{{ $registration->email }}</td>
                            <td>{{ $registration->registered_at->format('j. n. Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
