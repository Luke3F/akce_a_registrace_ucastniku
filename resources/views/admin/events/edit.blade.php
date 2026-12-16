@extends('layouts.app')

@section('title', 'Upravit akci')

@section('content')
    <h1>Upravit akci</h1>

    <form method="POST" action="{{ route('admin.events.update', $event) }}" class="card form" novalidate>
        @method('PUT')
        @include('admin.events._form')

        <div class="form-actions">
            <button type="submit" class="btn">Uložit</button>
            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-secondary">Zrušit</a>
        </div>
    </form>
@endsection
