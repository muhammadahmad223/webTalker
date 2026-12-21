@extends('layouts.auth')
@section('title', 'Log in | WebTalker')
@section('content')
<h1>Welcome back</h1>
<p class="muted mb-4">Log in to manage your chatbots.</p>
<form method="POST" action="{{ url('/login') }}">
    @csrf
    <div class="field">
        <label class="label" for="email">Email</label>
        <input class="input" id="email" name="email" type="email" placeholder="you&#64;example.com" autocomplete="email">
    </div>
    <div class="field">
        <div class="row-between"><label class="label" for="password">Password</label><a href="{{ url('/forgot-password') }}" style="font-size:.88rem;font-weight:700;color:var(--tangerine)">Forgot?</a></div>
        <input class="input" id="password" name="password" type="password" placeholder="Your password" autocomplete="current-password">
    </div>
    <button class="btn btn-primary btn-block btn-lg" type="submit">Log in</button>
</form>
<p class="center mt-4 muted">New to WebTalker? <a href="{{ url('/register') }}" style="font-weight:700;color:var(--ink);text-decoration:underline">Create an account</a></p>
@endsection
