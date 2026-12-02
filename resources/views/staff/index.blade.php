@extends('layouts.portal')

@section('title', 'Faculty & Staff')

@section('content')
    <h1>Faculty &amp; Staff Directory</h1>

    <dic class="card-grid">
        @foreach ($staff as $member)
            <div class="card staff-card">
                <img src="{{ $member->photo_url }}" alt="Photo of {{ $member->name }}">
                <h3>{{ $member->name }}</h3>
                <p class="position">{{ $member->position }}</p>
                <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $member->phone) }}">{{ $member->phone }}</a></p>
                <p><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></p>
            </div>
        @endforeach
    </div>
@endsection