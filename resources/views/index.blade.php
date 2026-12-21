<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Chatbot Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:640px">
    <h1 class="h3 mb-2">AI Chatbot Generator</h1>
    <p class="text-muted">Apni website ka link daalein. Hum us ka content padh kar ek chatbot bana denge jo aap apni site mein laga sakte hain.</p>

    <form method="POST" action="/bots" class="card card-body">
        @csrf
        <label for="url" class="form-label">Website URL</label>
        <input id="url" name="url" type="text" value="{{ old('url') }}" class="form-control @error('url') is-invalid @enderror" placeholder="https://example.com" required>
        @error('url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <button class="btn btn-primary mt-3">Chatbot banayein</button>
        <div class="form-text mt-2">Site padhne mein 10-30 second lag sakte hain, intezar karein.</div>
    </form>
</div>
</body>
</html>
