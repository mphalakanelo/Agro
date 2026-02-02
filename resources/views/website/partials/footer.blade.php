<footer class="position-relative z-index-10 d-print-none">
  <!-- Main block - menus, subscribe form-->
  <div class="py-6 bg-gray-200 text-muted">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-5 mb-lg-0">
          <div class="font-weight-bold text-uppercase text-dark mb-3">Botswana Services</div>
          <p>Discover Local Businesses</p>
          <ul class="list-inline">
            <li class="list-inline-item"><a class="text-muted text-hover-primary" target="_blank" title="twitter"><a href="https://twitter.com/BServicesOnline" target="_blank"><i class="fab fa-twitter"></i></a></li>
            <li class="list-inline-item"><a class="text-muted text-hover-primary" target="_blank" title="facebook"><a href="https://www.facebook.com/search/top?q=Botswana%20Services%20Online" target="_blank"><i class="fab fa-facebook"></i></a></li>
            <li class="list-inline-item"><a class="text-muted text-hover-primary" target="_blank" title="instagram"><a href="https://www.instagram.com/botswanaservices3/" target="_blank"><i class="fab fa-instagram"></i></a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-6 mb-5 mb-lg-0">
          <h6 class="text-uppercase text-dark mb-3">Getting Started</h6>
          <ul class="list-unstyled">
            {{-- <li><a class="text-muted" href="index.html">Pricing </a></li> --}}
            <li><a class="text-muted" href="{{ route('ourpracticeguidePage') }}">Our Practice Guide</a></li>
            <li><a class="text-muted" href="{{ route('websitecompliencestudyPage') }}">Website Complience Study</a></li>
            <li><a class="text-muted" href="{{ route('privacyPolicyPage') }}">Privacy Policy</a></li>
            <li><a class="text-muted" href="{{ route('termsOfUsePage') }}">Terms Of Use</a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-6 mb-5 mb-lg-0">
          <h6 class="text-uppercase text-dark mb-3">Company</h6>
          <ul class="list-unstyled">
            <li><a class="text-muted" href="{{ route('aboutUsPage')}}">About Botswana Services</a></li>
            <li><a class="text-muted" href="{{ route('ourTeamPage') }}">Our Team</a></li>
            {{-- <li><a class="text-muted" href="contact.html">Careers</a></li> --}}
          </ul>
        </div>
        <div class="col-lg-4">
          <p class="mb-3"> Subscribe to our mailing list.</p>
          <form id="subscription_form" method="POST" data-url="{{ route('subscribe')}}">
            @csrf
            <div class="input-group mb-3">
              <input class="form-control bg-transparent border-dark border-right-0" id="email" name="email" type="email" placeholder="Your Email Address" aria-label="Your Email Address">
              <p class="text text-danger email-error"></p>
              <div class="input-group-append">
                <button class="btn btn-outline-dark border-left-0" id="btnsubmit_subscribe" type="submit"> <i class="fa fa-paper-plane text-lg"></i></button>
              </div>
            </div>
          </form>
          <div class="d-flex align-items-center">
            <a class="navbar-brand py-1" href="{{ route('landingPage') }}">
              <img style="width: 100px;" src="{{asset('template/vendors/images/bot.png')}}" class="rounded float-right" alt="BITC"> <img style="width: 100px;" src="{{asset('template/vendors/images/bbll.png')}}" class="rounded float-left" alt="Brand Botswana">
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Copyright section of the footer-->
  <div class="py-4 font-weight-light bg-gray-800 text-gray-300">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-12 text-center ">
          <p class="text-sm mb-md-0">© {{ Carbon\Carbon::now()->year }}, Solid Care Services. All rights reserved.</p>
        </div>
        {{-- <div class="col-md-6">
            <ul class="list-inline mb-0 mt-2 mt-md-0 text-center text-md-right">
              <li class="list-inline-item"><img class="w-2rem" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/visa.svg" alt="..."></li>
              <li class="list-inline-item"><img class="w-2rem" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/mastercard.svg" alt="..."></li>
              <li class="list-inline-item"><img class="w-2rem" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/paypal.svg" alt="..."></li>
              <li class="list-inline-item"><img class="w-2rem" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/western-union.svg" alt="..."></li>
            </ul>
          </div> --}}
      </div>
    </div>
  </div>
</footer>