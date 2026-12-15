<footer class="footer-sand pt-4 pb-5 mt-auto">
    <div class="container">
        <div class="row py-3 mb-4 footer-top-bar align-items-center">
            <div class="col-12">
                <p class="mb-0 fw-semibold" style="color: #563F30;">
                    {{ __('ui.socialNetworks') }}
                </p>
            </div>
        </div>

        <div class="row gy-4 mb-5">
            <div class="col-12 col-md-6 col-lg-3">
                <h5 class="footer-heading">Presto.it</h5>
                <p class="mb-0" style="color: #2c221e; line-height: 1.65;">
                    {{ __('ui.footerDescription') }}
                </p>
            </div>

            <div class="col-6 col-md-6 col-lg-3">
                <h5 class="footer-heading">{{ __('ui.products') }}</h5>
                <ul class="footer-link-list">
                    <li><a href="{{ route('article.index') }}">{{ __('ui.products') }}</a></li>
                    <li><a href="{{ route('create.article') }}">{{ __('ui.publishArticle') }}</a></li>
                    <li><a href="{{ route('homepage') }}">Presto.it</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-6 col-lg-3">
                <h5 class="footer-heading">{{ __('ui.usefulLinks') }}</h5>
                <ul class="footer-link-list">
                    <li><a href="#">{{ __('ui.pricing') }}</a></li>
                    <li><a href="#">{{ __('ui.settings') }}</a></li>
                    <li><a href="#">{{ __('ui.orders') }}</a></li>
                    <li><a href="#">{{ __('ui.help') }}</a></li>
                </ul>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <h5 class="footer-heading">{{ __('ui.contact') }}</h5>
                <ul class="footer-link-list">
                    <li>Frattamaggiore (NA), Italia</li>
                    <li><a href="mailto:info@presto.it">info@presto.it</a></li>
                    <li><a href="tel:+390810000000">+39 081 000 0000</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-revisor-box p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">{{ __('ui.becomeRevisorTitle') }}</h5>
                <p class="mb-0" style="color: #563F30;">{{ __('ui.becomeRevisorText') }}</p>
            </div>
            <div>
                <a href="{{ route('become.revisor') }}" class="btn btn-brown">{{ __('ui.becomeRevisorBtn') }}</a>
            </div>
        </div>
    </div>
</footer>