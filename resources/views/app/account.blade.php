@extends('layouts.dashboard')
@section('title', 'Account | WebTalker')
@section('crumb', 'Account')

@section('content')
<div class="page-head"><div><h1>Account</h1><p>Manage your profile and password.</p></div></div>

<div class="grid grid-2" style="align-items:start">
    <div class="card">
        <h3 class="card-title">Profile</h3>
        <div class="field"><label class="label" for="pname">Full name</label><input class="input" id="pname" type="text" value="Muhammad Ahmad"></div>
        <div class="field"><label class="label" for="pemail">Email</label><input class="input" id="pemail" type="email" value="ahmad&#64;example.com"></div>
        <button class="btn btn-primary" data-demo="Demo only: saving will be connected soon">Save profile</button>
    </div>
    <div>
        <div class="card mb-4">
            <h3 class="card-title">Change password</h3>
            <div class="field"><label class="label" for="cp">Current password</label><input class="input" id="cp" type="password"></div>
            <div class="field"><label class="label" for="np">New password</label><input class="input" id="np" type="password"></div>
            <div class="field"><label class="label" for="np2">Confirm new password</label><input class="input" id="np2" type="password"></div>
            <button class="btn btn-primary" data-demo="Demo only: saving will be connected soon">Update password</button>
        </div>
        <div class="card card-blush">
            <h3 class="card-title">Delete account</h3>
            <p class="muted">This removes your account, chatbots and chat history.</p>
            <button class="btn btn-danger" data-demo="Demo only: delete will be connected soon">@include('partials.icon', ['name' => 'trash', 'size' => 16]) Delete account</button>
        </div>
    </div>
</div>
@endsection
