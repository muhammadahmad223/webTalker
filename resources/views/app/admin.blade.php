@extends('layouts.dashboard')
@section('title', 'Admin panel | WebTalker')
@section('crumb', 'Admin panel')

@section('content')
<div class="page-head">
    <div><h1>Admin panel</h1><p>Overview of all users and chatbots.</p></div>
    <span class="badge">Sample data</span>
</div>

<div class="grid grid-3 mb-4">
    <div class="stat card-peach"><div class="num">24</div><div class="lbl">Users</div></div>
    <div class="stat card-butter"><div class="num">31</div><div class="lbl">Chatbots</div></div>
    <div class="stat card-minty"><div class="num">412</div><div class="lbl">Messages today</div></div>
</div>

<h3>Users</h3>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Chatbots</th><th>Status</th><th></th></tr></thead>
        <tbody>
            <tr><td><strong>Ayesha Khan</strong></td><td>ayesha&#64;example.com</td><td>3</td><td><span class="badge b-mint">Active</span></td><td><button class="btn btn-sm" data-demo="Demo only: this will be connected soon">Block</button></td></tr>
            <tr><td><strong>Bilal Ahmed</strong></td><td>bilal&#64;example.com</td><td>1</td><td><span class="badge b-mint">Active</span></td><td><button class="btn btn-sm" data-demo="Demo only: this will be connected soon">Block</button></td></tr>
            <tr><td><strong>Sara Malik</strong></td><td>sara&#64;example.com</td><td>5</td><td><span class="badge b-mint">Active</span></td><td><button class="btn btn-sm" data-demo="Demo only: this will be connected soon">Block</button></td></tr>
            <tr><td><strong>Hamza Ali</strong></td><td>hamza&#64;example.com</td><td>0</td><td><span class="badge b-rose">Blocked</span></td><td><button class="btn btn-sm" data-demo="Demo only: this will be connected soon">Unblock</button></td></tr>
        </tbody>
    </table>
</div>
@endsection
