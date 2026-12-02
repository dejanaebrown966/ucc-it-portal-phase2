@extends('layouts.portal')

@section('title', $course->code)

@section('content')
    <p><a href="{{ route('courses.index') }}">&larr; Back to all courses</a></p>
    
    <div class="card">
        <h1>{{ $course->code }}: {{ $course->name }}</h1>
        <p><strong>Credits:</strong> {{ $course->credits }}</p>
        <p><strong>Prerequisites:</strong> {{ $course->prerequisites }}</p>
        <h3>Description</h3>
        <p>{{ $course->description }}</p>
    </div>
@endsection