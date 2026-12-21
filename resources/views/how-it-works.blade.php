@extends('layouts.public')

@section('title', 'How it works | WebTalker')

@section('content')

<section class="hero" style="padding-bottom:40px">
    <div class="container" style="max-width:860px">
        <span class="eyebrow">How it works</span>
        <h1 style="font-size:clamp(2.2rem,4.6vw,3.4rem)">From your link to a <span class="hl">working chatbot</span></h1>
        <p class="lead">WebTalker reads your website, builds a chatbot from what it finds, and gives you one line of code to add it to your site.</p>
    </div>
</section>

<section class="section" style="padding-top:20px">
    <div class="container" style="max-width:860px">
        <div class="grid" style="gap:20px">
            <div class="card" style="display:flex;gap:18px">
                <span class="step-no">1</span>
                <div><h3 style="margin-top:0">Enter your website link</h3><p>Create an account, add a new chatbot and paste the address of your website.</p></div>
            </div>
            <div class="card card-butter" style="display:flex;gap:18px">
                <span class="step-no s2">2</span>
                <div><h3 style="margin-top:0">WebTalker reads your website</h3><p>The pages of your site are read and their text is collected. The website name and main colour are detected so the chatbot can match your site.</p></div>
            </div>
            <div class="card card-blush" style="display:flex;gap:18px">
                <span class="step-no s3">3</span>
                <div><h3 style="margin-top:0">Check and adjust</h3><p>Try the chatbot with your own questions. You can change its name, colour and greeting.</p></div>
            </div>
            <div class="card card-minty" style="display:flex;gap:18px">
                <span class="step-no s4">4</span>
                <div style="min-width:0;flex:1">
                    <h3 style="margin-top:0">Add one line of code</h3>
                    <p style="margin-bottom:1rem">Copy the script tag and paste it into your website, just before the closing body tag.</p>
                    <div class="code" style="white-space:normal;word-break:break-all">&lt;script src="https://your-webtalker-address/widget.js" data-bot="YOUR_BOT_ID"&gt;&lt;/script&gt;</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section band-peach">
    <div class="container" style="max-width:860px">
        <div class="section-head" style="margin-bottom:24px">
            <h2>Where do I paste the script?</h2>
            <p>The chatbot runs in your visitor's browser, so it does not matter which language your backend uses. Add the line where your website's HTML is created.</p>
        </div>
        <div class="card card-flat">
            <table class="table-plain">
                <tr><th>Your website</th><th>Where to paste</th></tr>
                <tr><td><strong>Plain HTML</strong></td><td>Each page, just before the closing body tag</td></tr>
                <tr><td><strong>WordPress</strong></td><td>Footer of your theme, or a header/footer scripts plugin</td></tr>
                <tr><td><strong>Shopify</strong></td><td>theme.liquid, before the closing body tag</td></tr>
                <tr><td><strong>React / Vue / Angular</strong></td><td>The main index.html file</td></tr>
                <tr><td><strong>Laravel, Node, PHP</strong></td><td>Your main layout or template file</td></tr>
                <tr><td><strong>Website builders</strong></td><td>The custom code settings of the builder</td></tr>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:860px">
        <div class="section-head" style="margin-bottom:24px"><h2>Good to know</h2></div>
        <div class="grid grid-2">
            <div class="card card-butter"><h3 style="margin-top:0">Answers stay on topic</h3><p>The chatbot answers only from your website. If the answer is missing, it says so and the question is saved for you.</p></div>
            <div class="card card-blush"><h3 style="margin-top:0">Keep it up to date</h3><p>The chatbot knows your site as it was when it was last read. After you change your site, re-scan it.</p></div>
            <div class="card card-minty"><h3 style="margin-top:0">Some sites are harder to read</h3><p>Websites that build all of their content with JavaScript, including Flutter web, may not be readable yet.</p></div>
            <div class="card card-peach"><h3 style="margin-top:0">Your key stays private</h3><p>The AI service key lives on the WebTalker server and is never placed in the script you add to your site.</p></div>
        </div>
        <div class="center mt-4"><a class="btn btn-primary btn-lg" href="{{ url('/register') }}">Create your chatbot @include('partials.icon', ['name' => 'arrow', 'size' => 18])</a></div>
    </div>
</section>

@endsection
