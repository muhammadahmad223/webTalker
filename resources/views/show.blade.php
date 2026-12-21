<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $bot->name }} - Chatbot Ready</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:760px">
    <h1 class="h3 mb-3">Aap ka chatbot tayyar hai</h1>

    <div class="card mb-3"><div class="card-body">
        <p class="mb-1"><b>Site:</b> {{ $bot->url }}</p>
        <p class="mb-1"><b>Bot ka naam:</b> {{ $bot->name }}</p>
        <p class="mb-1"><b>Detect hua rang:</b>
            <span style="display:inline-block;width:18px;height:18px;border-radius:4px;vertical-align:middle;background:{{ $bot->theme_color }}"></span>
            {{ $bot->theme_color }}
        </p>
        <p class="mb-0"><b>Padha gaya text:</b> {{ number_format(mb_strlen($bot->content)) }} characters</p>
    </div></div>

    <div class="card mb-3"><div class="card-body">
        <h2 class="h6">Embed code (apni site ke &lt;/body&gt; se pehle paste karein)</h2>
        <pre class="bg-dark text-white p-3 rounded mb-2" style="white-space:pre-wrap"><code>{{ $embed }}</code></pre>
        <p class="text-muted small mb-0">Neeche daayein kone mein chat button isi code se chal raha hai. Click karke test karein.</p>
    </div></div>

    <details>
        <summary>Crawler ne kya padha (preview)</summary>
        <pre class="small mt-2" style="white-space:pre-wrap">{{ \Illuminate\Support\Str::limit($bot->content, 1500) }}</pre>
    </details>

    <a href="/" class="btn btn-link mt-3 ps-0">&larr; Naya bot banayein</a>
</div>

<script src="/widget.js" data-bot="{{ $bot->public_key }}"></script>
</body>
</html>
