@extends('layouts.auth')
@section('title', 'Reset password | WebTalker')
@section('content')
<h1>Forgot your password?</h1>
<p class="muted mb-4">Enter your email and we will send you a link to reset it.</p>
<form method="POST" action="{{ url('/forgot-password') }}">
    @csrf
    <div class="field">
        <label class="label" for="email">Email</label>
        <input class="input" id="email" name="email" type="email" placeholder="you&#64;example.com" autocomplete="email">
    </div>
    <button class="btn btn-primary btn-block btn-lg" type="submit">Send reset link</button>
</form>
<p class="center mt-4 muted"><a href="{{ url('/login') }}" style="font-weight:700;color:var(--ink);text-decoration:underline">Back to log in</a></p>
@endsection
