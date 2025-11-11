<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }} - MyBlog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />

    <main class="container mt-5 mb-5">
        <div class="card shadow-lg border-0">
            <img src="{{ $post->image }}" class="card-img-top" alt="Immagine articolo">
            <div class="card-body">
                <h1 class="card-title fw-bold mb-4">{{ $post->title }}</h1>
                <p class="card-text fs-5">{{ $post->content }}</p>
                <a href="{{ route('posts.index') }}" class="btn btn-secondary mt-3">← Torna agli articoli</a>
            </div>
        </div>
    </main>

    <x-footer />
</body>
</html>
