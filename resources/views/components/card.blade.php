<div class="card article-card mx-auto card-w text-center mb-3 h-100">
    <img src="{{ $article->images->isNotEmpty() ? $article->images->first()->getUrl(300, 300) : 'https://picsum.photos/200' }}"
         class="card-img-top"
         alt="{{ __('ui.articleImageAlt') }} {{ $article->title }}">
    <div class="card-body d-flex flex-column justify-content-between">
        <div>
            <h4 class="card-title">{{ $article->title }}</h4>
            <h6 class="card-subtitle mb-2">{{ $article->price }} €</h6>
        </div>
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3">
            <a href="{{ route('article.show', compact('article')) }}" class="btn btn-brown btn-sm">{{ __('ui.detail') }}</a>
            <a href="{{ route('byCategory', ['category' => $article->category]) }}"
               class="btn btn-outline-brown btn-sm">{{ $article->category ? __("ui." . $article->category->name) : __('ui.category') }}</a>
        </div>
    </div>
</div>