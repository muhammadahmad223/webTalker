@extends('layouts.dashboard')
@section('title', $bot->name . ' | WebTalker')
@section('crumb', 'My chatbots / ' . $bot->name)

@section('content')
<div class="page-head">
    <div style="min-width:0">
        <h1 style="display:flex;gap:12px;align-items:center"><span class="swatch" style="background:{{ $color }};width:20px;height:20px"></span> {{ $bot->name }}</h1>
        <p style="word-break:break-all">{{ $bot->url }}</p>
    </div>
    <span class="badge b-mint">Ready</span>
</div>

<div class="tabs">
    <button class="tab active" data-tab="overview">Overview</button>
    <button class="tab" data-tab="appearance">Appearance</button>
    <button class="tab" data-tab="knowledge">Knowledge</button>
    <button class="tab" data-tab="conversations">Conversations</button>
    <button class="tab" data-tab="unanswered">Unanswered</button>
    <button class="tab" data-tab="settings">Settings</button>
</div>

{{-- ===== Overview ===== --}}
<div class="tab-panel active" id="overview">
    <div class="card card-minty mb-4">
        <h3 class="card-title">Add the chatbot to your website</h3>
        <p class="mb-3">Copy this line and paste it into your website, just before the closing body tag.</p>
        <div class="code-wrap">
            <pre class="code" id="embedCode">{{ $embed }}</pre>
            <button class="btn btn-dark" data-copy="#embedCode">@include('partials.icon', ['name' => 'copy', 'size' => 18]) Copy</button>
        </div>
    </div>
    <div class="grid grid-2">
        <div class="card">
            <h3 class="card-title">Test it now</h3>
            <p class="muted">The chat button at the bottom right of this page is your live chatbot. Click it and ask a question about your website.</p>
        </div>
        <div class="card">
            <h3 class="card-title">Where do I paste it?</h3>
            <table class="table-plain">
                <tr><td><strong>HTML</strong></td><td>Before the closing body tag</td></tr>
                <tr><td><strong>WordPress</strong></td><td>Theme footer or a scripts plugin</td></tr>
                <tr><td><strong>Shopify</strong></td><td>theme.liquid</td></tr>
                <tr><td><strong>React / Vue</strong></td><td>index.html</td></tr>
            </table>
        </div>
    </div>
</div>

{{-- ===== Appearance ===== --}}
<div class="tab-panel" id="appearance">
    <div class="grid grid-2" style="align-items:start">
        <div class="card">
            <div class="field"><label class="label" for="bname">Chatbot name</label><input class="input" id="bname" type="text" value="{{ $bot->name }}"></div>
            <div class="field"><label class="label" for="bcolor">Main colour</label><input class="input" id="bcolor" type="color" value="{{ $color }}"><div class="help">Detected from your website. You can change it.</div></div>
            <div class="field"><label class="label" for="bgreet">Greeting message</label><textarea class="textarea" id="bgreet">Assalam o Alaikum! Main {{ $bot->name }} ka assistant hun. Aap kya poochna chahte hain?</textarea></div>
            <button class="btn btn-primary" data-demo="Demo only: saving will be connected soon">Save changes</button>
        </div>
        <div class="chat">
            <div class="chat-head" style="background:{{ $color }}"><span class="chat-ava">@include('partials.icon', ['name' => 'message', 'size' => 16])</span> {{ $bot->name }}</div>
            <div class="chat-body">
                <div class="msg bot">Assalam o Alaikum! Main {{ $bot->name }} ka assistant hun.</div>
                <div class="msg user" style="background:{{ $color }}">What services do you offer?</div>
            </div>
            <div class="chat-input"><span>Type your question...</span><span class="send-dot" style="background:{{ $color }}">@include('partials.icon', ['name' => 'send', 'size' => 15])</span></div>
        </div>
    </div>
</div>

{{-- ===== Knowledge ===== --}}
<div class="tab-panel" id="knowledge">
    <div class="grid grid-3 mb-4">
        <div class="stat card-peach"><div class="num">{{ $pageCount }}</div><div class="lbl">Pages read</div></div>
        <div class="stat card-butter"><div class="num">{{ $chars }}</div><div class="lbl">Characters of text</div></div>
        <div class="stat card-minty" style="display:flex;align-items:center;justify-content:space-between;gap:10px"><div><div class="lbl">Keep it fresh</div><span class="muted" style="font-size:.88rem">After you edit your site</span></div><button class="btn btn-sm" data-demo="Demo only: re-scan will be connected soon">@include('partials.icon', ['name' => 'refresh', 'size' => 16]) Re-scan</button></div>
    </div>
    <div class="grid grid-2" style="align-items:start">
        <div class="card">
            <h3 class="card-title">Pages the chatbot knows</h3>
            @forelse ($pages as $page)
                <div class="list-item"><span style="word-break:break-all">{{ $page }}</span><span class="badge b-mint">Read</span></div>
            @empty
                <p class="muted">No pages found.</p>
            @endforelse
        </div>
        <div class="card">
            <h3 class="card-title">Text preview</h3>
            <pre style="white-space:pre-wrap;word-break:break-word;margin:0;max-height:320px;overflow:auto;font:500 .85rem/1.6 var(--font-body);background:var(--cream);border:2px solid var(--ink);border-radius:12px;padding:12px">{{ $preview }}</pre>
        </div>
    </div>
</div>

{{-- ===== Conversations (sample) ===== --}}
<div class="tab-panel" id="conversations">
    <div class="row-between mb-3"><h3 class="mb-0" style="margin:0">Recent conversations</h3><span class="badge">Sample data</span></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Visitor asked</th><th>Language</th><th>Result</th><th>When</th></tr></thead>
            <tbody>
                <tr><td>What services do you offer?</td><td>English</td><td><span class="badge b-mint">Answered</span></td><td>10 min ago</td></tr>
                <tr><td>Fees kitni hai?</td><td>Roman Urdu</td><td><span class="badge b-mint">Answered</span></td><td>1 hour ago</td></tr>
                <tr><td>Do you offer weekend classes?</td><td>English</td><td><span class="badge b-rose">Not found</span></td><td>2 hours ago</td></tr>
                <tr><td>Aap ka contact number kya hai?</td><td>Roman Urdu</td><td><span class="badge b-mint">Answered</span></td><td>Yesterday</td></tr>
                <tr><td>Is there a hostel facility?</td><td>English</td><td><span class="badge b-rose">Not found</span></td><td>Yesterday</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- ===== Unanswered (sample) ===== --}}
<div class="tab-panel" id="unanswered">
    <div class="row-between mb-3"><h3 class="mb-0" style="margin:0">Questions the chatbot could not answer</h3><span class="badge">Sample data</span></div>
    <div class="card">
        <p class="muted">Add this information to your website, then re-scan, and the chatbot will be able to answer next time.</p>
        <div class="list-item"><div><strong>Do you offer weekend classes?</strong><span class="muted" style="font-size:.88rem">Asked 3 times</span></div><button class="btn btn-sm" data-demo="Demo only: this will be connected soon">Mark handled</button></div>
        <div class="list-item"><div><strong>Is there a hostel facility?</strong><span class="muted" style="font-size:.88rem">Asked 2 times</span></div><button class="btn btn-sm" data-demo="Demo only: this will be connected soon">Mark handled</button></div>
        <div class="list-item"><div><strong>Where is your second branch?</strong><span class="muted" style="font-size:.88rem">Asked 1 time</span></div><button class="btn btn-sm" data-demo="Demo only: this will be connected soon">Mark handled</button></div>
    </div>
</div>

{{-- ===== Settings ===== --}}
<div class="tab-panel" id="settings">
    <div class="grid grid-2" style="align-items:start">
        <div class="card">
            <h3 class="card-title">Allowed domains</h3>
            <p class="muted">The chatbot will only work on these websites. One per line.</p>
            <textarea class="textarea" placeholder="your-website.com"></textarea>
            <button class="btn btn-primary mt-3" data-demo="Demo only: saving will be connected soon">Save domains</button>
        </div>
        <div>
            <div class="card card-butter mb-4">
                <h3 class="card-title">Protection</h3>
                <div class="list-item"><span>Rate limit per visitor</span><span class="badge">20 per minute</span></div>
                <div class="list-item"><span>Maximum question length</span><span class="badge">500 characters</span></div>
                <div class="list-item"><span>AI service key</span><span class="badge b-mint">Kept on server</span></div>
            </div>
            <div class="card card-blush">
                <h3 class="card-title">Danger zone</h3>
                <p class="muted">Deleting a chatbot removes it and its chat history.</p>
                <button class="btn btn-danger" data-demo="Demo only: delete will be connected soon">@include('partials.icon', ['name' => 'trash', 'size' => 16]) Delete chatbot</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ url('/widget.js') }}" data-bot="{{ $bot->public_key }}"></script>
@endsection
