@extends('layouts.app')

@section('title', 'Nová akce')

@section('content')
    <h1>Nová akce</h1>

    <form method="POST" action="{{ route('admin.events.store') }}" class="card form" novalidate>
        @include('admin.events._form')

        <div class="form-actions">
            <button type="submit" class="btn">Vytvořit</button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Zrušit</a>
        </div>
    </form>
@endsection
