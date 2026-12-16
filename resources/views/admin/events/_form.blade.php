{{-- Společná pole formuláře pro vytvoření i úpravu akce --}}
@csrf

<div class="field">
    <label for="title">Název *</label>
    <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required maxlength="255"
           @error('title') aria-invalid="true" @enderror>
    @error('title') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="location">Místo *</label>
    <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}" required maxlength="255"
           @error('location') aria-invalid="true" @enderror>
    @error('location') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="field-row">
    <div class="field">
        <label for="starts_at">Začátek *</label>
        <input type="datetime-local" id="starts_at" name="starts_at" required
               value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}"
               @error('starts_at') aria-invalid="true" @enderror>
        @error('starts_at') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="capacity">Kapacita *</label>
        <input type="number" id="capacity" name="capacity" min="1" required
               value="{{ old('capacity', $event->capacity) }}"
               @error('capacity') aria-invalid="true" @enderror>
        @error('capacity') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="field field-check">
    <input type="checkbox" id="published" name="published" value="1" @checked(old('published', $event->published))>
    <label for="published">Publikovat (zobrazit ve veřejném seznamu)</label>
</div>
