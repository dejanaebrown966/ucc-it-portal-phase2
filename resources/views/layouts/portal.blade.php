<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-wdith, initial-scale=1">
    <title>@yield('title', 'Home') | {{ config('app.name') }}</title>
    @PwaHead
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>

<header class="site-header">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">UCC IT Portal</a>
        <nav class="main-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('staff.index') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">Staff</a>
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('admissions') }}" class="{{ request()->routeIs('admissions') ? 'active' : '' }}">Admissions</a>
            <a href="{{ route('social') }}" class="{{ request()->routeIs('social') ? 'active' : '' }}">Social Media</a>
            <a href="{{ route('contact.create') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact the HOD</a>   
        </nav>
    </div>
</header>


<main>
    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')   
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; {{ date('Y') }} University of the Commonwealth Caribbean (UCC) &ndash; IT Department</p>
        <p>
            <a href="mailto:{{ config('portal.hod_email') }}">{{ config('portal.hod_email') }}</a>
            &nbsp;|&nbsp;
            <a href="{{ route('login') }}">Staff login</a>
        </p>
    </div>
</footer>

<a class="email-fab"
    href="mailto:{{ config('portal.hod_email') }}?subject=Enquiry%20from%20the%20UCC%20IT%20Portal"
    aria-label="Email the Head of Department"
    title="Email the Head of Department">&#9993;</a>

@RegisterServiceWorkerScript
</body>
</html>