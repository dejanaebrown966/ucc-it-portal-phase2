@extends('layouts.portal')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <h1>Welcome to the UCC IT Department</h1>
        <p>Meet our staff, explore our courses, learn how to apply, and get in touch with the Head of Department.</p>
        <a class="btn" href="{{ route('admissions') }}">How to apply</a>
    </section>

    <div class="card-grid">
        <div class="card">
            <h3>Faculty &amp; Staff</h3>
            <p>See who we are and call or email us directly.</p>
            <a href="{{ route('staff.index') }}">View the directory</a>
        </div>
        <div class="card">
            <h3>Courses</h3>
            <p>Browse the IT courses, credits and prerequisites.</p>
            <a href="{{ route('courses.index') }}">View courses</a>
        </div>  
        <div class="card">
            <h3>Admissions</h3>
            <p>Find the entry requirements and apply online.</p>
            <a href="{{ route('admissions') }}">Start here</a>
        </div>
        <div class="card">
            <h3>Social Media</h3>
            <p>Follow UCC on Facebook, X and Instagram.</p>
            <a href="{{ route('social') }}">See our feeds</a>
        </div>
        <div class="card">
            <h3>Contact the HOD</h3>
            <p>Send a message to the Head of Department.</p>
            <a href="{{ route('contact.create') }}">Send a message</a>
        </div>
    </div>
@endsection