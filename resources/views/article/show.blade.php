<x-layout>
    <div class="container-fluid detail-section py-5">
        <div class="container py-3">
            <div class="row justify-content-center align-items-center text-center mb-4">
                <div class="col-12">
                    <h1 class="display-4 fw-bold">{{ __('ui.articleDetailTitle') }}: <span class="fst-italic">{{ $article->title }}</span></h1>
                </div>
            </div>

            <div class="row justify-content-center align-items-center g-4 py-3">
                <div class="col-12 col-md-6 mb-3">
                    <div class="detail-panel p-3 text-center">
                        @if ($article->images->count() > 0)
                            <div id="carouselExample" class="carousel slide">
                                <div class="carousel-inner">
                                    @foreach ($article->images as $key => $image)
                                        <div class="carousel-item @if ($loop->first) active @endif">
                                            <img src="{{ $image->getUrl(300, 300) }}"
                                                 class="d-block w-100 rounded-4 shadow-sm"
                                                 alt="{{ __('ui.articleImageAlt') }} {{ $key + 1 }} - {{ $article->title }}">
                                        </div>
                                    @endforeach
                                </div>
                                @if ($article->images->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" style="filter: brightness(0);" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" style="filter: brightness(0);" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                @endif
                            </div>
                        @else
                            <img src="https://picsum.photos/300"
                                 class="d-block w-100 rounded-4 shadow-sm"
                                 alt="Nessuna foto inserita dall'utente">
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <div class="detail-panel p-4 p-md-5 text-center">
                        <h2 class="display-6 mb-3">
                            <span class="fw-bold">{{ __('ui.title') }}: </span>{{ $article->title }}
                        </h2>
                        <hr class="detail-divider my-4">
                        <div class="d-flex flex-column justify-content-center">
                            <h4 class="detail-price mb-3">{{ __('ui.price') }}: {{ $article->price }} €</h4>
                            <h5 class="fw-semibold mb-2">{{ __('ui.description') }}:</h5>
                            <p class="mb-0" style="color: #563F30; line-height: 1.7;">{{ $article->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>