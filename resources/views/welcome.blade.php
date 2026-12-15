<x-layout>
    <div class="container-fluid text-center hero-section text-white d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center align-items-center">
                <div class="col-12 col-md-8">
                    <h1 class="display-1 fw-bold tracking-tight text-uppercase mb-3">Presto.it</h1>
                    <p class="fs-4 mb-4 text-light opacity-90">
                        {{ __('ui.heroSubtitle') }}
                    </p>

                    <div class="my-4">
                        @auth
                            <a class="btn btn-warning btn-lg fw-semibold px-4 py-3 shadow" href="{{ route('create.article') }}">
                                <i class="bi bi-plus-circle me-2"></i>{{ __('ui.publishArticle') }}
                            </a>
                        @endauth
                    </div>

                    @if (session()->has('errorMessage'))
                        <div class="alert alert-danger text-center shadow rounded-3 w-75 mx-auto border-0 py-3 mt-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('errorMessage') }}
                        </div>
                    @endif

                    @if (session()->has('message'))
                        <div class="alert alert-success text-center shadow rounded-3 w-75 mx-auto border-0 py-3 mt-3">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('message') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sezione Articoli -->
    <div class="container my-5 py-4">
        <div class="row justify-content-center mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-1 text-dark">{{ __('ui.latestArticles') }}</h2>
                <div class="bg-warning mx-auto rounded mb-4" style="width: 60px; height: 4px;"></div>
            </div>
        </div>

        <div class="row height-custom justify-content-center align-items-stretch g-4">
            @forelse ($articles as $article)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="col-12 py-5 text-center text-muted">
                    <div class="display-6 mb-3"><i class="bi bi-inbox text-secondary"></i></div>
                    <h3>{{ __('ui.noArticles') }}</h3>
                    <p class="text-secondary small">{{ __('ui.noArticlesSubtitle') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>