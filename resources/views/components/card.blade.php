<div class="card mx-auto card-w shadow text-center mb-3">
    <img src="{{ $article->images->isNotEmpty() ? Storage::url($article->images->first()->path) : 'https://picsum.photos/200' }}"
         class="card-img-top"
         alt="{{ __('ui.articleImageAlt') }} {{ $article->title }}">
    <div class="card-body">
        <h4 class="card-title">{{ $article->title }}</h4>
        <h6 class="card-subtitle text-body-secondary">{{ $article->price }} €</h6>
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-4">
            <a href="{{ route('article.show', compact('article')) }}" class="btn btn-primary btn-sm">{{ __('ui.detail') }}</a>
            <a href="{{ route('byCategory', ['category' => $article->category]) }}"
                class="btn btn-outline-info btn-sm">{{ $article->category ? __("ui." . $article->category->name) : __('ui.category') }}</a>
        </div>
    </div>
</div>