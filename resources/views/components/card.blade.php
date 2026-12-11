<div class="card mx-auto card-w shadow text-center mb-3">
    <img src="https://picsum.photos/200" class="card-img-top" alt="Immagine dell'articolo {{ $article->title }}">
    <div class="card-body">
        <h4 class="card-title">{{ $article->title }}</h4>
        <h6 class="card-subtitle text-body-secondary">{{ $article->price }} €</h6>
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-4">
            <a href="{{ route('article.show', compact('article')) }}" class="btn btn-primary btn-sm">Dettaglio</a>
            <a href="{{ route('byCategory', ['category' => $article->category]) }}"
                class="btn btn-outline-info btn-sm">{{ $article->category->name ?? 'Categoria' }}</a>
        </div>
    </div>
</div>