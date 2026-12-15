<!-- Footer -->
<footer class="text-center text-lg-start bg-custom-sand">
  <!-- Section: Social media -->
  <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom border-dark-subtle">
    <!-- Left -->
    <div class="me-5 d-none d-lg-block">
      <span class="fw-medium">{{ __('ui.socialNetworks') }}</span>
    </div>
    <!-- Left -->

    <!-- Right -->
    <div>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-facebook-f"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-twitter"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-google"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-linkedin"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-github"></i>
      </a>
    </div>
    <!-- Right -->
  </section>
  <!-- Section: Social media -->

  <!-- Section: Links -->
  <section class="">
    <div class="container text-center text-md-start pt-5 pb-2">
      <!-- Grid row -->
      <div class="row">
        <!-- Grid column -->
        <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
          <h6 class="text-uppercase fw-bold mb-4">
            <i class="fas fa-gem me-3"></i>Presto.it
          </h6>
          <p class="mb-0">
            {{ __('ui.footerDescription') }}
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
          <h6 class="text-uppercase fw-bold mb-4">
            {{ __('ui.products') }}
          </h6>
          <p class="mb-2"><a href="#!" class="text-reset">Angular</a></p>
          <p class="mb-2"><a href="#!" class="text-reset">React</a></p>
          <p class="mb-2"><a href="#!" class="text-reset">Vue</a></p>
          <p class="mb-0"><a href="#!" class="text-reset">Laravel</a></p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
          <h6 class="text-uppercase fw-bold mb-4">
            {{ __('ui.usefulLinks') }}
          </h6>
          <p class="mb-2"><a href="#!" class="text-reset">{{ __('ui.pricing') }}</a></p>
          <p class="mb-2"><a href="#!" class="text-reset">{{ __('ui.settings') }}</a></p>
          <p class="mb-2"><a href="#!" class="text-reset">{{ __('ui.orders') }}</a></p>
          <p class="mb-0"><a href="#!" class="text-reset">{{ __('ui.help') }}</a></p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-4">
          <h6 class="text-uppercase fw-bold mb-4">{{ __('ui.contact') }}</h6>
          <p class="mb-2"><i class="fas fa-home me-3"></i> New York, NY 10012, US</p>
          <p class="mb-2"><i class="fas fa-envelope me-3"></i> info@example.com</p>
          <p class="mb-2"><i class="fas fa-phone me-3"></i> + 01 234 567 88</p>
          <p class="mb-0"><i class="fas fa-print me-3"></i> + 01 234 567 89</p>
        </div>
        <!-- Grid column -->
      </div>
      <!-- Grid row -->

      <!-- Become revisor styled card/banner -->
      <div class="p-4 mt-3 mb-2 rounded-3 shadow-sm"
           style="background-color: #F7F2ED; border: 1px solid #9A7B64;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-center text-md-start">
          <div>
            <h5 class="fw-bold mb-1" style="color: #563F30;">{{ __('ui.becomeRevisorTitle') }}</h5>
            <p class="mb-0" style="color: #2c221e;">{{ __('ui.becomeRevisorText') }}</p>
          </div>
          <a href="{{ route('become.revisor') }}" class="btn btn-brown px-4 py-2 flex-shrink-0">
            {{ __('ui.becomeRevisorBtn') }}
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- Section: Links -->

  <!-- Copyright -->
  <div class="text-center p-4 mt-3" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2021 Copyright:
    <a class="text-reset fw-bold" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
  <!-- Copyright -->
</footer>
<!-- Footer -->