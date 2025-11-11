<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Articoli - MyBlog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navbar />

    <main class="container my-5">
        <h1 class="text-center mb-5 fw-bold">Tutti gli articoli</h1>

        <div class="row">
            @forelse($posts as $post)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0">
                        <img src="{{ $post->image }}" class="card-img-top" alt="Immagine articolo">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($post->content, 120) }}</p>
                        </div>
                        <div class="card-footer bg-white border-0 text-center pb-3">
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Leggi di più</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center">
                    <p class="fs-4 text-danger">😕 Nessun articolo trovato.</p>
                </div>
            @endforelse
        </div>
    </main>

    <x-footer />
</body>
</html>
