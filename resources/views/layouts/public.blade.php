<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WebTalker')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/webtalker.css') }}" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <div class="container nav">
        <a class="logo" href="{{ url('/') }}">
            <span class="logo-mark">@include('partials.icon', ['name' => 'message', 'size' => 18])</span>
            <span>Web<b>Talker</b></span>
        </a>
        <button class="nav-toggle" data-toggle="navLinks" aria-label="Menu">@include('partials.icon', ['name' => 'menu', 'size' => 22])</button>
        <nav class="nav-links" id="navLinks">
            <a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
            <a class="{{ request()->is('how-it-works') ? 'active' : '' }}" href="{{ url('/how-it-works') }}">How it works</a>
            <a href="{{ url('/#features') }}">Features</a>
            <a href="{{ url('/#faq') }}">FAQ</a>
            <div class="nav-actions">
                <a class="btn btn-sm" href="{{ url('/login') }}">Log in</a>
                <a class="btn btn-sm btn-primary" href="{{ url('/register') }}">Get started</a>
            </div>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a class="logo" href="{{ url('/') }}"><span class="logo-mark">@include('partials.icon', ['name' => 'message', 'size' => 18])</span><span>Web<b>Talker</b></span></a>
                <p style="margin-top:1rem;color:#cfc4b3;max-width:22rem">A URL-based AI chatbot generator for websites, with Urdu and Roman Urdu support.</p>
            </div>
            <div>
                <h4>Product</h4>
                <a href="{{ url('/how-it-works') }}">How it works</a>
                <a href="{{ url('/#features') }}">Features</a>
                <a href="{{ url('/#faq') }}">FAQ</a>
            </div>
            <div>
                <h4>Account</h4>
                <a href="{{ url('/login') }}">Log in</a>
                <a href="{{ url('/register') }}">Create account</a>
            </div>
        </div>
        <div class="footer-bottom">Final Year Project &middot; Department of Computer Science, Govt. Graduate College Bahawalnagar</div>
    </div>
</footer>

<script src="{{ asset('js/webtalker.js') }}"></script>
</body>
</html>
