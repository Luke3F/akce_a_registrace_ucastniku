@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <p><a href="{{ route('events.index') }}">← Zpět na seznam akcí</a></p>

    <div class="detail">
        <section class="detail__info">
            <h1>{{ $event->title }}</h1>
            <dl class="facts">
                <dt>Místo</dt>
                <dd>{{ $event->location }}</dd>
                <dt>Začátek</dt>
                <dd>{{ $event->starts_at->translatedFormat('l j. F Y, H:i') }}</dd>
                <dt>Kapacita</dt>
                <dd>{{ $event->capacity }}</dd>
                <dt>Zbývá míst</dt>
                <dd data-testid="remaining"><strong>{{ $event->remainingCapacity() }}</strong></dd>
            </dl>
        </section>

        <section class="detail__form card">
            <h2>Registrace</h2>

            {{-- Formulář se zobrazí, jen dokud jsou volná místa --}}
            @if ($event->isRegistrationOpen())
                <form method="POST" action="{{ route('registrations.store', $event) }}" novalidate>
                    @csrf

                    <div class="field">
                        <label for="name">Jméno a příjmení</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="255"
                               @error('name') aria-invalid="true" @enderror>
                        @error('name') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255"
                               @error('email') aria-invalid="true" @enderror>
                        @error('email') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn">Registrovat se</button>
                </form>
            @else
                @error('capacity') <p class="error">{{ $message }}</p> @enderror
                <p class="alert alert-error">Kapacita akce je naplněna, registrace je uzavřena.</p>
            @endif
        </section>
    </div>
@endsection
