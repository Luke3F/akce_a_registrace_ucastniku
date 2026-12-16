@extends('layouts.app')

@section('title', 'Nadcházející akce')

@section('content')
    <h1>Nadcházející akce</h1>

    {{-- Filtr; GET, aby šel výsledek sdílet odkazem --}}
    <form method="GET" action="{{ route('events.index') }}" class="filters">
        <div class="field">
            <label for="month">Měsíc</label>
            <input type="month" id="month" name="month" value="{{ $filters['month'] ?? '' }}">
        </div>

        <div class="field">
            <label for="location">Místo</label>
            <select id="location" name="location">
                <option value="">Všechna místa</option>
                @foreach ($locations as $location)
                    <option value="{{ $location }}" @selected(($filters['location'] ?? '') === $location)>{{ $location }}</option>
                @endforeach
            </select>
        </div>

        <div class="filters__actions">
            <button type="submit" class="btn">Filtrovat</button>
            @if (! empty(array_filter($filters)))
                <a href="{{ route('events.index') }}" class="btn btn-secondary">Zrušit filtr</a>
            @endif
        </div>
    </form>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @if ($events->isEmpty())
        <p class="empty">Žádné akce neodpovídají zadání.</p>
    @else
        {{-- Mřížka karet akcí --}}
        <div class="event-grid">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>

        {{ $events->links('partials.pagination') }}
    @endif
@endsection
