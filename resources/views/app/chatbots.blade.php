@extends('layouts.dashboard')
@section('title', 'My chatbots | WebTalker')
@section('crumb', 'My chatbots')

@section('content')
<div class="page-head">
    <div><h1>My chatbots</h1><p>Every website you have connected to WebTalker.</p></div>
    <a class="btn btn-primary" href="{{ url('/app/chatbots/create') }}">@include('partials.icon', ['name' => 'plus', 'size' => 18]) Create chatbot</a>
</div>

<div class="grid grid-3">
    @forelse ($bots as $bot)
        <div class="card">
            <div class="row-between">
                <span style="display:flex;gap:10px;align-items:center;min-width:0"><span class="swatch" style="background:{{ $bot->theme_color }}"></span><strong style="font-size:1.1rem">{{ $bot->name }}</strong></span>
                <span class="badge b-mint">Ready</span>
            </div>
            <p class="muted mt-3" style="word-break:break-all">{{ $bot->url }}</p>
            <p class="muted" style="font-size:.88rem">Created {{ $bot->created_at->diffForHumans() }}</p>
            <a class="btn btn-sm btn-sun mt-2" href="{{ url('/app/chatbots/' . $bot->public_key) }}">Manage chatbot @include('partials.icon', ['name' => 'arrow', 'size' => 15])</a>
        </div>
    @empty
        <div class="card empty" style="grid-column:1/-1">
            <span class="icon-badge">@include('partials.icon', ['name' => 'message', 'size' => 26])</span>
            <h3>No chatbots yet</h3>
            <p class="muted">Create your first one from your website link.</p>
            <a class="btn btn-primary" href="{{ url('/app/chatbots/create') }}">Create chatbot</a>
        </div>
    @endforelse
</div>
@endsection
