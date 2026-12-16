@extends('layouts.app')

@section('title', 'Správa akcí')

@section('content')
    <div class="page-head">
        <h1>Správa akcí</h1>
        <a href="{{ route('admin.events.create') }}" class="btn">+ Nová akce</a>
    </div>

    @if ($events->isEmpty())
        <p class="empty">Zatím nejsou žádné akce.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Název</th>
                        <th>Místo</th>
                        <th>Začátek</th>
                        <th>Obsazenost</th>
                        <th>Stav</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td><a href="{{ route('admin.events.show', $event) }}">{{ $event->title }}</a></td>
                            <td>{{ $event->location }}</td>
                            <td>{{ $event->starts_at->format('j. n. Y H:i') }}</td>
                            <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                            <td>
                                @if (! $event->published)
                                    <span class="badge">Nepublikováno</span>
                                @elseif ($event->starts_at->isPast())
                                    <span class="badge">Proběhlo</span>
                                @else
                                    <span class="badge badge-free">Veřejné</span>
                                @endif
                            </td>
                            <td class="actions">
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-small btn-secondary">Upravit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $events->links('partials.pagination') }}
    @endif
@endsection
