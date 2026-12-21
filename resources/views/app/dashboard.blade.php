@extends('layouts.dashboard')
@section('title', 'Dashboard | WebTalker')
@section('crumb', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Welcome back, Ahmad</h1>
        <p>Here is how your chatbots are doing.</p>
    </div>
    <a class="btn btn-primary" href="{{ url('/app/chatbots/create') }}">@include('partials.icon', ['name' => 'plus', 'size' => 18]) Create chatbot</a>
</div>

<div class="grid grid-4 mb-4">
    <div class="stat card-peach"><div class="num">{{ $botCount }}</div><div class="lbl">Chatbots</div></div>
    <div class="stat card-butter"><span class="badge stat-tag">Sample</span><div class="num">128</div><div class="lbl">Conversations</div></div>
    <div class="stat card-minty"><span class="badge stat-tag">Sample</span><div class="num">94%</div><div class="lbl">Answered</div></div>
    <div class="stat card-blush"><span class="badge stat-tag">Sample</span><div class="num">7</div><div class="lbl">Unanswered</div></div>
</div>

<div class="card mb-4">
    <div class="row-between mb-3"><h3 class="card-title mb-0" style="margin:0">Your chatbots</h3><a class="btn btn-sm" href="{{ url('/app/chatbots') }}">View all</a></div>
    @forelse ($bots as $bot)
        <div class="list-item">
            <div style="display:flex;gap:12px;align-items:center;min-width:0">
                <span class="swatch" style="background:{{ $bot->theme_color }}"></span>
                <div style="min-width:0"><strong>{{ $bot->name }}</strong><span class="muted" style="font-size:.9rem">{{ $bot->url }}</span></div>
            </div>
            <a class="btn btn-sm btn-sun" href="{{ url('/app/chatbots/' . $bot->public_key) }}">Manage</a>
        </div>
    @empty
        <div class="empty">
            <span class="icon-badge">@include('partials.icon', ['name' => 'message', 'size' => 26])</span>
            <h3>No chatbots yet</h3>
            <p class="muted">Paste your website link and your first chatbot will be ready in a minute.</p>
            <a class="btn btn-primary" href="{{ url('/app/chatbots/create') }}">Create your first chatbot</a>
        </div>
    @endforelse
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="row-between"><h3 class="card-title">Conversations this week</h3><span class="badge">Sample data</span></div>
        <div class="bars">
            <div class="bar" style="--h:40"><span>Mon</span></div>
            <div class="bar" style="--h:62"><span>Tue</span></div>
            <div class="bar" style="--h:48"><span>Wed</span></div>
            <div class="bar" style="--h:85"><span>Thu</span></div>
            <div class="bar" style="--h:70"><span>Fri</span></div>
            <div class="bar" style="--h:30"><span>Sat</span></div>
            <div class="bar" style="--h:22"><span>Sun</span></div>
        </div>
    </div>
    <div class="card">
        <div class="row-between"><h3 class="card-title">Recent unanswered questions</h3><span class="badge">Sample data</span></div>
        <div class="list-item"><div><strong>Do you offer weekend classes?</strong><span class="muted" style="font-size:.85rem">2 hours ago</span></div><span class="badge b-rose">Not found</span></div>
        <div class="list-item"><div><strong>Is there a hostel facility?</strong><span class="muted" style="font-size:.85rem">Yesterday</span></div><span class="badge b-rose">Not found</span></div>
        <div class="list-item"><div><strong>Where is your second branch?</strong><span class="muted" style="font-size:.85rem">2 days ago</span></div><span class="badge b-rose">Not found</span></div>
    </div>
</div>
@endsection
