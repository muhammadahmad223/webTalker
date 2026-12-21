<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WebTalker')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Hamari apni CSS sab se aakhir mein, taake Bootstrap ke rang badal sake --}}
    <link href="{{ asset('css/webtalker.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-md wt-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand wt-brand" href="{{ url('/') }}">Web<strong>Talker</strong></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-md-0">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('how-it-works') ? 'active' : '' }}" href="{{ url('/how-it-works') }}">How it works</a></li>
            </ul>
            <div class="d-flex gap-2">
                {{-- Login/Register Step 2 mein banenge, tab tak yeh links khaali hain --}}
                <a href="#" class="btn btn-quiet">Log in</a>
                <a href="#" class="btn btn-accent">Get started</a>
            </div>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="wt-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <div>
            <span class="wt-brand" style="font-size:1.05rem">Web<strong>Talker</strong></span>
            <span class="ms-2">URL-based AI chatbot generator</span>
        </div>
        <div>Final Year Project &middot; Department of Computer Science, Govt. Graduate College Bahawalnagar</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
