{{-- Karta akce ve veřejném seznamu --}}
@props(['event'])

@php
    $remaining = $event->remainingCapacity();
    $full = $remaining === 0;
@endphp

<article {{ $attributes->class(['event-card', 'is-full' => $full]) }}>
    <div class="event-card__date" aria-hidden="true">
        <span class="event-card__day">{{ $event->starts_at->format('j') }}</span>
        <span class="event-card__month">{{ $event->starts_at->translatedFormat('M') }}</span>
    </div>

    <div class="event-card__body">
        <h2 class="event-card__title">
            <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
        </h2>

        <ul class="event-card__meta">
            <li>📍 {{ $event->location }}</li>
            <li>🕒 <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->translatedFormat('j. F Y, H:i') }}</time></li>
        </ul>

        <div class="event-card__footer">
            @if ($full)
                <span class="badge badge-full">Obsazeno</span>
            @else
                <span class="badge badge-free">Volná místa: {{ $remaining }} / {{ $event->capacity }}</span>
            @endif

            <a href="{{ route('events.show', $event) }}" class="btn btn-small">Detail</a>
        </div>
    </div>
</article>
