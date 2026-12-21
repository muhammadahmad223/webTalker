@extends('layouts.dashboard')
@section('title', 'Website analyzer | WebTalker')
@section('crumb', 'Website analyzer')

@section('content')
<div class="page-head">
    <div><h1>Website analyzer</h1><p>Basic SEO and security checks for your website.</p></div>
</div>

<div class="card mb-4">
    <form data-analyze>
        <div class="field mb-0" style="margin:0">
            <label class="label" for="aurl">Website link</label>
            <div class="code-wrap">
                <input class="input" id="aurl" type="text" placeholder="https://your-website.com">
                <button class="btn btn-primary" type="submit">@include('partials.icon', ['name' => 'search', 'size' => 18]) Analyze</button>
            </div>
            <div class="help">Only passive checks are done. Nothing is attacked or changed on your website.</div>
        </div>
    </form>
</div>

<div id="report" class="hidden">
    <div class="row-between mb-3"><h3 style="margin:0">Report for https://your-website.com</h3><span class="badge">Sample report</span></div>
    <div class="grid grid-2" style="align-items:start">
        <div class="card card-minty">
            <h3 class="card-title">SEO</h3>
            <div class="ring" style="--v:82;--c:var(--mint)"><span>82</span></div>
            <div class="mt-4">
                <div class="check"><span class="dot pass">@include('partials.icon', ['name' => 'check', 'size' => 14])</span><div><strong>Page title found</strong><small>Length is good for search results.</small></div></div>
                <div class="check"><span class="dot warn">@include('partials.icon', ['name' => 'alert', 'size' => 14])</span><div><strong>Meta description is missing</strong><small>Add a short summary of the page.</small></div></div>
                <div class="check"><span class="dot pass">@include('partials.icon', ['name' => 'check', 'size' => 14])</span><div><strong>One main heading (H1)</strong><small>Headings are structured well.</small></div></div>
                <div class="check"><span class="dot warn">@include('partials.icon', ['name' => 'alert', 'size' => 14])</span><div><strong>3 images have no alt text</strong><small>Alt text helps search and accessibility.</small></div></div>
                <div class="check"><span class="dot pass">@include('partials.icon', ['name' => 'check', 'size' => 14])</span><div><strong>sitemap.xml and robots.txt found</strong><small>Search engines can discover your pages.</small></div></div>
            </div>
        </div>
        <div class="card card-butter">
            <h3 class="card-title">Security</h3>
            <div class="ring" style="--v:64;--c:var(--sun)"><span>64</span></div>
            <div class="mt-4">
                <div class="check"><span class="dot pass">@include('partials.icon', ['name' => 'check', 'size' => 14])</span><div><strong>HTTPS is enabled</strong><small>The certificate is valid.</small></div></div>
                <div class="check"><span class="dot warn">@include('partials.icon', ['name' => 'alert', 'size' => 14])</span><div><strong>HSTS header is missing</strong><small>Tells browsers to always use HTTPS.</small></div></div>
                <div class="check"><span class="dot fail">@include('partials.icon', ['name' => 'alert', 'size' => 14])</span><div><strong>Clickjacking protection missing</strong><small>Add the X-Frame-Options or frame-ancestors setting.</small></div></div>
                <div class="check"><span class="dot warn">@include('partials.icon', ['name' => 'alert', 'size' => 14])</span><div><strong>No Content Security Policy</strong><small>Limits where scripts can load from.</small></div></div>
                <div class="check"><span class="dot pass">@include('partials.icon', ['name' => 'check', 'size' => 14])</span><div><strong>No mixed content found</strong><small>All resources load over HTTPS.</small></div></div>
            </div>
        </div>
    </div>
</div>
@endsection
