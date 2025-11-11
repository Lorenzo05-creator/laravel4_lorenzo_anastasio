<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Home - MyBlog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />

    <main class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Benvenuto nel mio Blog!</h1>
            <p class="text-muted">Scopri gli ultimi articoli pubblicati 👇</p>
        </div>

        <div class="row">
          @foreach($latest as $post)
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-lg h-100">
            <img src="{{ $post->image }}" class="card-img-top" alt="Immagine">
            <div class="card-body">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="card-text">{{ Str::limit($post->content, 100) }}</p>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Leggi di più</a>
            </div>
        </div>
    </div>
@endforeach

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('posts.index') }}" class="btn btn-outline-dark">Vedi tutti gli articoli</a>
        </div>
    </main>

    <x-footer />
</body>
</html>
