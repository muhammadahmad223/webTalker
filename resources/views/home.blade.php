@extends('layouts.public')

@section('title', 'WebTalker | Give your website a voice')

@section('content')

{{-- ===== Hero ===== --}}
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="pill"><span class="dot-live"></span> AI chatbot generator for websites</span>
            <h1>Give your website a <span class="hl">voice</span>.</h1>
            <p class="lead">Paste your website link. WebTalker reads your pages and builds a chatbot that answers visitors from your own content, in Urdu, Roman Urdu and English.</p>
            <div class="btn-row">
                <a class="btn btn-primary btn-lg" href="{{ url('/register') }}">Get started @include('partials.icon', ['name' => 'arrow', 'size' => 18])</a>
                <a class="btn btn-lg" href="{{ url('/how-it-works') }}">See how it works</a>
            </div>
            <div class="chips">
                <span class="chip">Urdu</span><span class="chip">Roman Urdu</span><span class="chip">English</span><span class="chip">One line of code</span>
            </div>
        </div>

        <div class="hero-art" aria-hidden="true">
            <span class="shape s-sun"></span><span class="shape s-rose"></span><span class="shape s-mint"></span>
            <div class="chat">
                <div class="chat-head"><span class="chat-ava">@include('partials.icon', ['name' => 'message', 'size' => 16])</span> Sample Academy</div>
                <div class="chat-body">
                    <div class="msg bot">Assalam o Alaikum! How can I help you today?</div>
                    <div class="msg user">Admission ke liye kya chahiye?</div>
                    <div class="msg bot">Admission ke liye previous result card, CNIC ya B-Form ki copy aur 2 photos chahiye.</div>
                </div>
                <div class="chat-input"><span>Type your question...</span><span class="send-dot">@include('partials.icon', ['name' => 'send', 'size' => 15])</span></div>
            </div>
            <div class="float-card fc-1"><span class="swatches"><i style="background:var(--tangerine)"></i><i style="background:var(--sun)"></i><i style="background:var(--rose)"></i></span> Matches your colours</div>
            <div class="float-card fc-2">@include('partials.icon', ['name' => 'check', 'size' => 16]) Answers from your site only</div>
        </div>
    </div>
</section>

{{-- ===== How it works ===== --}}
<section class="section band-butter">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">How it works</span>
            <h2>From link to chatbot in three steps</h2>
            <p>No training data to prepare. Everything is taken from your website.</p>
        </div>
        <div class="grid grid-3">
            <div class="card">
                <span class="step-no">1</span>
                <h3>Paste your link</h3>
                <p>Add your website address. WebTalker reads its pages and picks up the name and main colour.</p>
            </div>
            <div class="card">
                <span class="step-no s2">2</span>
                <h3>Review the chatbot</h3>
                <p>Test it with your own questions. Change its name, colour and greeting if you like.</p>
            </div>
            <div class="card">
                <span class="step-no s3">3</span>
                <h3>Add one line of code</h3>
                <p>Paste a single script tag into your website and the chat window appears for every visitor.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== Features ===== --}}
<section class="section" id="features">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Features</span>
            <h2>Everything a small website needs</h2>
            <p>Built for schools, academies and local businesses that cannot afford custom chatbot development.</p>
        </div>
        <div class="grid grid-3">
            <div class="card card-peach">
                <span class="icon-badge">@include('partials.icon', ['name' => 'file'])</span>
                <h3>Answers from your content</h3>
                <p>Replies come only from your website. When an answer is not there, the chatbot says so.</p>
            </div>
            <div class="card card-butter">
                <span class="icon-badge ib-sun">@include('partials.icon', ['name' => 'droplet'])</span>
                <h3>Matches your website</h3>
                <p>The chatbot uses your website name and main colour, so it looks like a part of your site.</p>
            </div>
            <div class="card card-blush">
                <span class="icon-badge ib-rose">@include('partials.icon', ['name' => 'type'])</span>
                <h3>Urdu, Roman Urdu, English</h3>
                <p>Visitors ask in the language they are comfortable with and get a reply in the same one.</p>
            </div>
            <div class="card card-minty">
                <span class="icon-badge ib-mint">@include('partials.icon', ['name' => 'code'])</span>
                <h3>One-line install</h3>
                <p>A single script tag adds the chat window to any website. No plugin or server on your side.</p>
            </div>
            <div class="card card-butter">
                <span class="icon-badge ib-sun">@include('partials.icon', ['name' => 'chart'])</span>
                <h3>Dashboard and insights</h3>
                <p>See chat history and the questions the chatbot could not answer, then improve your website.</p>
            </div>
            <div class="card card-peach">
                <span class="icon-badge">@include('partials.icon', ['name' => 'shield'])</span>
                <h3>Built with safeguards</h3>
                <p>API keys stay on the server. Rate limits and allowed domains protect every chatbot from misuse.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== Who is it for ===== --}}
<section class="section band-blush">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow" style="background:#fff">Who it is for</span>
            <h2>Made for the websites around us</h2>
            <p>Any website with useful information that visitors keep asking about.</p>
        </div>
        <div class="chips">
            <span class="chip">Schools</span><span class="chip">Academies</span><span class="chip">Clinics</span><span class="chip">Shops</span>
            <span class="chip">Restaurants</span><span class="chip">Software houses</span><span class="chip">Freelancers</span><span class="chip">Event pages</span>
        </div>
    </div>
</section>

{{-- ===== FAQ ===== --}}
<section class="section" id="faq">
    <div class="container" style="max-width:820px">
        <div class="section-head">
            <span class="eyebrow">FAQ</span>
            <h2>Good questions</h2>
        </div>
        <details class="faq" open>
            <summary>Do I need to know coding?</summary>
            <p>No. You paste your link, then copy one line of code into your website. On WordPress or a website builder, it goes into the custom code or footer settings.</p>
        </details>
        <details class="faq">
            <summary>Which websites does it work with?</summary>
            <p>Standard websites such as WordPress, Shopify and hand-coded sites. Websites that build all of their content with JavaScript, including Flutter web, may not be readable yet.</p>
        </details>
        <details class="faq">
            <summary>What if the chatbot does not know the answer?</summary>
            <p>It says so instead of guessing, and the question appears in your Unanswered Questions list so you can update your website.</p>
        </details>
        <details class="faq">
            <summary>Does my website need to be online?</summary>
            <p>It must be publicly reachable when WebTalker reads it. After that, the chatbot works on any page where you add the script.</p>
        </details>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="section" style="padding-top:0">
    <div class="container">
        <div class="cta">
            <h2>Ready to give your website a voice?</h2>
            <p>Create your first chatbot from a link.</p>
            <a class="btn btn-dark btn-lg" href="{{ url('/register') }}">Get started @include('partials.icon', ['name' => 'arrow', 'size' => 18])</a>
        </div>
    </div>
</section>

@endsection
