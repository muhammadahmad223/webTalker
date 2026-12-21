@extends('layouts.auth')
@section('title', 'Create account | WebTalker')
@section('content')
<h1>Create your account</h1>
<p class="muted mb-4">Build your first chatbot in a few minutes.</p>
<form method="POST" action="{{ url('/register') }}">
    @csrf
    <div class="field">
        <label class="label" for="name">Full name</label>
        <input class="input" id="name" name="name" type="text" placeholder="Your name" autocomplete="name">
    </div>
    <div class="field">
        <label class="label" for="email">Email</label>
        <input class="input" id="email" name="email" type="email" placeholder="you&#64;example.com" autocomplete="email">
    </div>
    <div class="field">
        <label class="label" for="password">Password</label>
        <input class="input" id="password" name="password" type="password" placeholder="At least 8 characters" autocomplete="new-password">
    </div>
    <div class="field">
        <label class="label" for="password_confirmation">Confirm password</label>
        <input class="input" id="password_confirmation" name="password_confirmation" type="password" placeholder="Repeat password" autocomplete="new-password">
    </div>
    <button class="btn btn-primary btn-block btn-lg" type="submit">Create account</button>
</form>
<p class="center mt-4 muted">Already have an account? <a href="{{ url('/login') }}" style="font-weight:700;color:var(--ink);text-decoration:underline">Log in</a></p>
@endsection
