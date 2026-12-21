<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard | WebTalker')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/webtalker.css') }}" rel="stylesheet">
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <a class="logo" href="{{ url('/') }}"><span class="logo-mark">@include('partials.icon', ['name' => 'message', 'size' => 18])</span><span>Web<b>Talker</b></span></a>

        <a class="side-link {{ request()->is('app/dashboard') ? 'active' : '' }}" href="{{ url('/app/dashboard') }}">@include('partials.icon', ['name' => 'layout']) Dashboard</a>
        <a class="side-link {{ request()->is('app/chatbots') || (request()->is('app/chatbots/*') && !request()->is('app/chatbots/create')) ? 'active' : '' }}" href="{{ url('/app/chatbots') }}">@include('partials.icon', ['name' => 'message']) My chatbots</a>
        <a class="side-link {{ request()->is('app/chatbots/create') ? 'active' : '' }}" href="{{ url('/app/chatbots/create') }}">@include('partials.icon', ['name' => 'plus']) Create chatbot</a>
        <a class="side-link {{ request()->is('app/analyzer') ? 'active' : '' }}" href="{{ url('/app/analyzer') }}">@include('partials.icon', ['name' => 'search']) Website analyzer</a>

        <div class="side-label">Settings</div>
        <a class="side-link {{ request()->is('app/account') ? 'active' : '' }}" href="{{ url('/app/account') }}">@include('partials.icon', ['name' => 'user']) Account</a>
        <a class="side-link {{ request()->is('app/admin') ? 'active' : '' }}" href="{{ url('/app/admin') }}">@include('partials.icon', ['name' => 'users']) Admin panel</a>
        <a class="side-link" href="{{ url('/login') }}">@include('partials.icon', ['name' => 'logout']) Log out</a>

        <div class="side-user">
            <span class="avatar">MA</span>
            <div><strong>Muhammad Ahmad</strong><small>ahmad&#64;example.com</small></div>
        </div>
    </aside>

    <div class="main">
        <div class="topbar">
            <div class="topbar-title">
                <button class="sidebar-toggle" data-toggle="sidebar" aria-label="Menu">@include('partials.icon', ['name' => 'menu', 'size' => 20])</button>
                @yield('crumb', 'Dashboard')
            </div>
            <a class="btn btn-sm btn-primary" href="{{ url('/app/chatbots/create') }}">@include('partials.icon', ['name' => 'plus', 'size' => 16]) New chatbot</a>
        </div>
        <div class="content">
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('js/webtalker.js') }}"></script>
@yield('scripts')
</body>
</html>
