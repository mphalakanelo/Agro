<!DOCTYPE html>
<html lang="en">

<head>
  @include('website.partials.head')
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
  <link rel="stylesheet" type="text/css" href="{{ asset('botswanaservices/css/landingpage.css') }}">
  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-00K74NHT3S"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-00K74NHT3S');
  </script>

  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Welcome To Botswana Services Online directory</title>
    <meta name="description" content="Struggling to promote your local business or service?Join Botswana Services Online business directory to promote your local Botswana business service.Online registration is free for all local batswana.">
    <meta name="keywords" content="Botswana ,Services, Business, Africa, Online, Directory">
  </head>
  <body style="padding-top: 72px;">
    <a href="https://api.whatsapp.com/send?phone=+26773512090&text=Hello" class="float" target="_blank">
      <i class="fa fa-whatsapp my-float"></i>
    </a>

    <!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>

    <!-- Your Chat Plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat"></div>

  <!-- Your Chat Plugin code -->
  <div id="fb-customer-chat" class="fb-customerchat"></div>

  @include('website.partials.header')
  <section class="hero-home">
    <div class="swiper-container hero-slider swiper-container-fade swiper-container-horizontal">
      <div class="swiper-wrapper dark-overlay" style="transition-duration: 0ms;">
        <div class="swiper-slide" style="background-image: url('template/vendors/images/Attachment/HOMEPAGE 1.JPG');  object-fit: cover; width: 1349px; height: 600px; opacity: 1; transform: translate3d(0px, 0px, 0px); transition-duration: 0ms;"></div>
        <div class="swiper-slide swiper-slide-prev" style="background-image: url('template/vendors/images/Attachmet/HOMEPAGE 2.jpg'); width: 1349px; object-fit: cover; height:600px; opacity: 1; transform: translate3d(-1349px, 0px, 0px); transition-duration: 0ms;"></div>
        <div class="swiper-slide swiper-slide-active" style="background-image: url('template/vendors/images/Attachment/HOMEPAGE 3.jpg') ;object-fit: cover; width: 1349px; height: 600px; opacity: 1; transform: translate3d(-2698px, 0px, 0px); transition-duration: 0ms;"></div>
        <div class="swiper-slide swiper-slide-next" style="background-image: url('template/vendors/images/Attachment/HOMEPAGE 4.jpg'); object-fit: cover; width: 1349px; height: 600px; opacity: 0; transform: translate3d(-4047px, 0px, 0px); transition-duration: 0ms;"></div>
      </div>
      <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
      <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
    </div>
    <div class="container py-6 py-md-3 text-white z-index-20">
      <div class="row">
        <div class="col-xl-10">
          {{-- <div class="text-center text-lg-left">
              <p class="subtitle letter-spacing-4 mb-2 text-secondary text-shadow">The best holiday experience</p>
              <h1 class="display-3 font-weight-bold text-shadow">Stay like a local</h1>
            </div> --}}
          <div class="search-bar mt-5 p-3 p-lg-1 pl-lg-4">
            <form action="{{ route('search.index') }}" method="GET" class="_form" id="_form">
              <div class="row">
                <div class="col-lg-6 form-group">
                  <div id="search-typeahead" data-url="{{ route('searchAutoCompleteData') }}">
                    <input class="form-control border-0 shadow-0 autocomplete" type="text" name="name" placeholder="What are you searching for?">
                  </div>
                </div>
                <div class="col-lg-4 form-group">
                  <div id="location-typeahead" data-url="{{ route('locationAutoCompleteData') }}">
                    {{-- <label class="label-absolute" for="location"><i class="fa fa-crosshairs"></i><span class="sr-only">City</span></label> --}}
                    <input class="form-control border-0 shadow-0 locations" type="text" name="locations" placeholder="Location" id="locations">
                  </div>
                </div>
                <div class="col-lg-2">
                  <button class="btn btn-primary btn-block rounded-xl h-100" type="submit">Search </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="py-6 bg-gray-100">
    <div class="container">
      <div class="text-center pb-lg-4">
        <h1 class="subtitle text-secondary">Discover Local Businesses</h1>
        <h2 class="mb-5">What we offer</h2>
      </div>
      <div class="row">
        <div class="col-lg-4 mb-3 mb-lg-0 text-center">
          <div class="px-0 px-lg-3">
            <div class="icon-rounded bg-primary-light mb-3">
              <i class="icon-copy dw dw-search"></i>
            </div>
            <h3 class="h5">Business Directory</h3>
            <p class="text-muted">We list all business for free to help customers access information about services.</p>
          </div>
        </div>
        <div class="col-lg-4 mb-3 mb-lg-0 text-center">
          <div class="px-0 px-lg-3">
            <div class="icon-rounded bg-primary-light mb-3">
              <span><i class="icon-copy dw dw-like"></i> <i class="icon-copy dw dw-thumb-down"></i></span>
            </div>
            <h3 class="h5">Business Reviews</h3>
            <p class="text-muted">Customers are always looking to engage with Companies by leaving reviews after paying for goods and services.</p>
          </div>
        </div>
        <div class="col-lg-4 mb-3 mb-lg-0 text-center">
          <div class="px-0 px-lg-3">
            <div class="icon-rounded bg-primary-light mb-3">
              <i class="icon-copy dw dw-deal"></i>
            </div>
            <h3 class="h5">Increased Audience</h3>
            <p class="text-muted">Access to different markets by heping you and your business standout in a competitive market.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="pt-md-10  pt-8 pb-6 bg-white">
    <div class="container pt-5">
      <div class="section-title text text-center">
        <h1 class="subtitle text-secondary">MOST POPULAR SERVICES</h1>
        <h2 class="mb-5">Explore and connect with great local businesses</h2>
      </div>
      <div class="row">
        @foreach ($categories as $key=>$value)
        @if ($key % 2 == 0)
        <div class="col-md-4 col-lg-4 col-xs-12 mt-2 mb-2">
          <div class="card shadow-lg border-0 w-100 border-0 hover-animate" style="background-image: url('{{ isset($value->image) ? Storage::disk('s3')->url($value->image) : '' }}'); background-position: center; background-size: cover; ">
            <div class="card-body text-center">
              @if ( isset($value->name))

              <form action="{{ route('search.index') }}" method="GET" class="_form" id="_form">
                <input type="hidden" class="form-control border-0 shadow-0 autocomplete" type="text" name="name" value="{{ $value->name }}" placeholder="What are you searching for?">

                <div class="d-flex align-items-center h-100 text-white justify-content-center py-6 py-lg-7">
                  <button class="btn btn-primary" style="background-color: Transparent; border:none;" type="submit">
                    <p style="color: rgb(255, 255, 255);">{{ $value->name }} </p>
                  </button>
                </div>
              </form>
              @endif
            </div>
          </div>
        </div>
        @else
        <div class="col-md-4 col-lg-4 col-xs-12 mt-2 mb-2">
          <div class="card shadow-lg border-0 w-100 border-0 hover-animate" style="background-image: url('{{ isset($value->image) ? Storage::disk('s3')->url($value->image) : '' }}'); background-position: center; background-size: cover; ">
            <div class="card-body text-center">
              @if ( isset($value->name))

              <form action="{{ route('search.index') }}" method="GET" class="_form" id="_form">
                <input type="hidden" class="form-control border-0 shadow-0 autocomplete" type="text" name="name" value="{{ $value->name }}" placeholder="What are you searching for?">

                <div class="d-flex align-items-center h-100 text-white justify-content-center py-6 py-7">
                  <button class="btn btn-primary" style="background-color: Transparent; border:none;" type="submit">
                    <p style="color: rgb(255, 255, 255);">{{ $value->name }} </p>
                  </button>
                </div>
              </form>
              @endif
            </div>
          </div>
        </div>
      </section>
      <section class="pt-md-10  pt-8 pb-6 bg-white">
        <div class="container pt-5">
            <div class="section-title text text-center">

                <h1 class="subtitle text-secondary">Discover Local Businesses</h1>
                <h2 class="mb-5">Newly Registered Businesses</h2>
            </div>

          <div class="row">
              @foreach ($businesses as $business)
               <div class="col-sm-4 mb-2 mt-2">
                    <div class="card-border">
                        <div class="card-th">
                                <p class="text text-center p-2"><span class="badge badge-success">Joined @if(isset($business->created_at ) ){{ $business->created_at->diffForHumans() }}@endif</span></p>

            </div>

            <div class="card-body p-1">

              <h6 style="text-align: center;" class="m-2"><a class="text-decoration-none text-dark" href="{{ route('showBusinessPage',$business->uuid) }}">{{ ucfirst(Str::substr($business->name, 0, 1))}}{{ strtolower(Str::substr($business->name, 1, Str::length($business->name))) }}</a></h6>
              {{---<div class="d-flex card-subtitle mb-3">
                                  <ul>
                                  @foreach ($business->categories as $category)
                                    <li class="flex-grow-1 mb-0 text-muted text-sm">{{ $category->name }}</li>
              @endforeach
              </ul>
            </div>--}}

            @foreach($business->branches as $branch)
            <p style="text-align:center;"><span class="text text-info"><i class="icon-copy dw dw-map2"></i> </span> {{ $branch->location_id ? $branch->location->name :   'n/a' }}</p>
            @endforeach

            <div class="star">
              @include('website.components._star_ratings',['averageRating' => $business->averageRating()])
            </div>
          </div>
         </div>
                    <div class="col-md-4 d-lg-flex align-items-center justify-content-end"><a class="text-muted text-sm" href="{{ route('search.index') }}">
                   See all newly registered busineses<i class="fas fa-angle-double-right ml-4"></i></a></div>
               </div>
      </section>

      @include('website.partials.footer')
      @include('website.partials.scripts')
      <script src="{{ asset('js/scripts/autoComplete.js')  }}" defer></script>
      <script src="{{ asset('template/src/plugins/bootstrap-star-rating/js/star-rating.js') }}" defer></script>
      <script>
          $(function () {
              "use strict";
              var avgRating = $('#avg-rating');
              avgRating.rating({ displayOnly:true,hoverEnabled: false });

              $('#whatsAppDiv').floatingWhatsApp({
                phone: '+26773106254',
                popupMessage: 'Hello, how can we help you?',
                message: "I need help",
                showPopup: true,
                showOnIE: false,
                headerTitle: 'Welcome!',
            });
          });
      </script>


<!-- Messenger Chat Plugin Code -->


  @include('website.partials.footer')
  @include('website.partials.scripts')
  <script src="{{ asset('js/scripts/autoComplete.js')  }}" defer></script>
  <script src="{{ asset('template/src/plugins/bootstrap-star-rating/js/star-rating.js') }}" defer></script>
  <script>
    $(function() {
      "use strict";
      var avgRating = $('#avg-rating');
      avgRating.rating({
        displayOnly: true,
        hoverEnabled: false
      });

      $('#whatsAppDiv').floatingWhatsApp({
        phone: '+26773106254',
        popupMessage: 'Hello, how can we help you?',
        message: "I need help",
        showPopup: true,
        showOnIE: false,
        headerTitle: 'Welcome!',
      });
    });
  </script>
</body>

</html>
