@extends('layouts.dashboard')
@section('title', 'Create chatbot | WebTalker')
@section('crumb', 'Create chatbot')

@section('content')
<div class="page-head">
    <div><h1>Create a chatbot</h1><p>Paste the link of your website. We will do the rest.</p></div>
</div>

<div class="grid grid-2" style="align-items:start">
    <div class="card">
        <form method="POST" action="{{ url('/bots') }}" data-loading>
            @csrf
            <div class="field">
                <label class="label" for="url">Website link</label>
                <input class="input @error('url') is-error @enderror" id="url" name="url" type="text" value="{{ old('url') }}" placeholder="https://your-website.com" required>
                @error('url')
                    <div class="error-text">{{ $message }}</div>
                @enderror
                <div class="help">Use a public website. Reading it can take 10 to 30 seconds.</div>
            </div>
            <button class="btn btn-primary btn-lg" type="submit">@include('partials.icon', ['name' => 'zap', 'size' => 18]) Create chatbot</button>
        </form>
    </div>

    <div class="card card-butter">
        <h3 class="card-title">What happens next</h3>
        <div class="list-item"><div style="display:flex;gap:12px"><span class="step-no" style="width:34px;height:34px;font-size:1rem">1</span><div><strong>We read your pages</strong><span class="muted">The text of your website is collected.</span></div></div></div>
        <div class="list-item"><div style="display:flex;gap:12px"><span class="step-no s2" style="width:34px;height:34px;font-size:1rem">2</span><div><strong>We detect your look</strong><span class="muted">Website name and main colour.</span></div></div></div>
        <div class="list-item"><div style="display:flex;gap:12px"><span class="step-no s3" style="width:34px;height:34px;font-size:1rem">3</span><div><strong>You get your chatbot</strong><span class="muted">Test it and copy one line of code.</span></div></div></div>
    </div>
</div>

<div class="loading" id="loading">
    <div class="spinner"></div>
    <h3 style="margin:0">Reading your website...</h3>
    <p class="muted" style="margin:0">This can take up to 30 seconds. Please keep this page open.</p>
</div>
@endsection
