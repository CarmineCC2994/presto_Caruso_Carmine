<x-layout>
    <div class="container-fluid category-section">
        <div class="row py-5 justify-content-center align-items-center text-center">
            <div class="col-12 pt-5">
                @php
                    $catKey = \Illuminate\Support\Str::slug($category->name, '_');
                    $catLabel = __("ui.$catKey") !== "ui.$catKey" ? __("ui.$catKey") : $category->name;
                @endphp
                <h1 class="display-2">{{ __('ui.articlesOfCategory') }} <span class="fst-italic fw-bold">{{ $catLabel }}</span></h1>
            </div>
        </div>
        <div class="row height-custom justify-content-center align-items-center py-5">
            @forelse ($articles as $article)
                <div class="col-12 col-md-3 mb-4">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="col-12 text-center">
                    <h3>
                        {{ __('ui.noArticlesInCategory') }}
                    </h3>
                    @auth
                        <a class="btn btn-brown my-5" href="{{ route('create.article') }}">{{ __('ui.create') }}</a>
                    @endauth
                </div>
            @endforelse
        </div>
    </div>
</x-layout>