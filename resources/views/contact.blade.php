@extends('layouts.portal')

@section('title', 'Contact the HOD')

@section('content')
    <h1>Contact the Head of Department</h1>

    <div class="card">
        <form method="POST" action="{{ route('contact.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Your name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email">Your email</label>
                <input type="text" id="email" name="email" value="{{ old('email') }}">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" value="{{ old('subject') }}">
                @error('subject') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6">{{ old('message') }}</textarea>
                @error('message') <p class="error">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn">Send message</button>
        </form>
    </div>
@endsection