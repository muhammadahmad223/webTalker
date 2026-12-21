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
<div class="auth">
    <aside class="auth-art">
        <a class="logo" href="{{ url('/') }}"><span class="logo-mark" style="background:#fff">@include('partials.icon', ['name' => 'message', 'size' => 18])</span><span style="color:var(--ink)">Web<b style="color:var(--ink)">Talker</b></span></a>
        <span class="shape a1"></span><span class="shape a2"></span>
        <div>
            <h2>Your website, answering visitors all day.</h2>
            <ul>
                <li><span class="icon-badge">@include('partials.icon', ['name' => 'link', 'size' => 16])</span> Paste a link, get a chatbot</li>
                <li><span class="icon-badge">@include('partials.icon', ['name' => 'type', 'size' => 16])</span> Urdu, Roman Urdu and English</li>
                <li><span class="icon-badge">@include('partials.icon', ['name' => 'code', 'size' => 16])</span> One line of code to install</li>
            </ul>
        </div>
        <div style="font-size:.9rem;font-weight:600;position:relative;z-index:2">Final Year Project &middot; GGC Bahawalnagar</div>
    </aside>
    <section class="auth-form">
        <div class="auth-box">
            @yield('content')
        </div>
    </section>
</div>
<script src="{{ asset('js/webtalker.js') }}"></script>
</body>
</html>
