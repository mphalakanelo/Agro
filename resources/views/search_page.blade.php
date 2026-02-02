<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <script data-ad-client="ca-pub-2755822404452956" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    <!-- switchery css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/src/plugins/switchery/switchery.min.css') }}">
    @include('website.partials.head')
    <style>
        .tt-menu {
            background-color: white;
            width: 100%;
            height: auto;
            padding: 0.5rem;
            border: 1px solid #ccc;
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, .2);

        }

        .tt-suggestion {
            padding: 3px 20px;
            font-size: 18px;
            line-height: 24px;
            width: 100%;
            cursor: pointer;
            color: black;
        }

        .twitter-typeahead {
            width: 100%;
        }
    </style>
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

</head>

<body style="padding-top: 72px;">
    @include('website.partials.topbar')
    @include('website.partials.header')
    <section class="hero py-6 py-lg-7 text-white dark-overlay">
        <div class="swiper-container hero-slider swiper-container-fade swiper-container-horizontal">
            <div class="swiper-wrapper dark-overlay" style="transition-duration: 0ms;">
                <div class="swiper-slide swiper-slide-prev" style="background-image: url('template/vendors/images/Attachment/HOMEPAGE 2.jpg'); width: 1349px; object-fit: cover; height: 256px; opacity: 1; transform: translate3d(-1349px, 0px, 0px); transition-duration: 0ms;"></div>
            </div>
            <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
        </div>
    </section>

    <section class="py-6 p-3">
        <div class="container-fluid">
            {{-- <div class="row justify-content-center">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                        <!-- Badge -->
                        <span class="badge badge-pill badge-primary mb-3">
                            <h5><span class="text text-uppercase">Discover Local Businesses</span></h5>
                        </span>

                    </div>
                </div> --}}
            <div class="row justify-content-center">
                <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 ">
                            <form data-url="{{ route('testSearch') }}" method="GET" class="_form" id="_form">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6">
                                        <div clsass="form-group">
                                            <div id="search-typeahead" data-url="{{ route('searchAutoCompleteData') }}">
                                                <input class="form-control border-top-0 border-left-0 border-right-0 shadow autocomplete" style="width:100%;" name="name" type="text" placeholder="What are looking for?">
                                                <span class="text text-danger error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="form-group">
                                            <div id="location-typeahead" data-url="{{ route('locationAutoCompleteData') }}">
                                                <input class="form-control border-top-0 border-left-0 border-right-0 shadow locations" name="locations" type="text" placeholder="Location">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2  offset-sm-3 offset-lg-0">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-md btn-primary shadow border-0 btnSearch">
                                                Search
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </form>

                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <p>
                            <form>
                                <div class="form-group">
                                    <label for="my-location">Use My Location</label>
                                    <input type="checkbox" id="my-location" name="my-location" class="switch-btn" data-color="#a683eb">
                                    <label for="open">Show Open Businesses</label>
                                    <input type="checkbox" id="open" name="open" checked class="switch-btn" data-color="#0099ff">

                                </div>
                                <div class="form-group">

                                </div>
                            </form>

                            </p>
                        </div>
                    </div>
                    <section class="py-2">
                        <div class="container ">
                            <h6>Categories</h6>
                            <div class="horizontal-row ">
                                @foreach ($categories as $category)

                                @if($category->business_count > 3)

                                <button type="button" data-name="{{ $category->name }}" class="badge badge-primary li-category-search"> {{ $category->name }} <span class="text text-warning">{{ $category->business_count }}
                                        <div class="col-sm-1 col-xs-1 col-md-1 col-lg-1"></div>
                                    </span></button>

                                @endif

                                @endforeach
                            </div>
                        </div>
                    </section>

                    <div class="row">
                        <div class="col-sm-12 border border-secondary mb-2 mt-2" id="toscroll">
                            <div class="container position-relative ">
                                <!-- Breadcrumbs -->
                                <div class="text-center">
                                    <p class="mb-2"><a class="btn btn-lg btn-warining" href="{{ route('advertPricingPage') }}">Click here to enquire about this ad space</a></p>
                                    <p class="text-muted text-small">It's free! </p>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 mb-2 mt-2">
                            <h6 class="text text-center text-info searching-loader">
                                @include('layouts.loaders.spinner') searching..
                            </h6>
                        </div>
                        <div class="col-sm-12 mb-2 mt-2">
                            <div class="d-flex justify-content-between align-items-center flex-column flex-md-row mb-4">
                                <div class="mr-3">
                                    <h6 class="text text-dark mb-3 mb-md-0 resultTextOutput"></h6>
                                </div>
                            </div>
                            <div class="list-group justify-content-between" id="htmlOutput">
                            </div>
                            <div class="d-flex justify-content-between align-items-center flex-column flex-md-row mb-4">
                                <div class="mr-3">
                                    <p class="text text-dark mb-3 mb-md-0"><strong id="resultsSuggestion"></strong></p>
                                </div>
                            </div>
                            <div class="list-group justify-content-between" id="placesOutput">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-2 col-sm-12 col-xs-12">
                    <div class="row p-2">
                        <div class="col-sm-12  mb-2 mt-2">
                            <h6>Featured This Week</h6>
                            <section class="hero py-6 py-lg-7 text-white dark-overlay">
                                <div class="swiper-container hero-slider swiper-container-fade swiper-container-vertical">
                                    <div class="swiper-wrapper dark-overlay" style="transition-duration: 0ms;">
                                        <div class="swiper-slide" style="background-image: url('https://res.cloudinary.com/https-xyola-com/image/upload/v1599134405/home_section_bwx_v61opu.png');  object-fit: cover; width: 1349px; height:256px; opacity: 1; transform: translate3d(0px, 0px, 0px); transition-duration: 0ms;"></div>
                                        <div class="swiper-slide swiper-slide-prev" style="background-image: url('https://www.gobotswana.com/sites/default/files/styles/main_image/public/topimages/image_lounge_10.jpg?itok=YYzbzdAJ'); width: 1349px; object-fit: cover; height:256px; opacity: 1; transform: translate3d(-1349px, 0px, 0px); transition-duration: 0ms;"></div>
                                        <div class="swiper-slide swiper-slide-active" style="background-image: url('https://themediabox.co.za/wp-content/uploads/2021/03/Advertising.webp') ;object-fit: cover; width: 1349px; height:256px; opacity: 1; transform: translate3d(-2698px, 0px, 0px); transition-duration: 0ms;"></div>
                                        <div class="swiper-slide swiper-slide-next" style="background-image: url('https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.gobotswana.com%2Fnode%3Fqt-resources_block%3D2&psig=AOvVaw3QYJfGeLYpRNIEk68XTqvJ&ust=1621362362298000&source=images&cd=vfe&ved=2ahUKEwiqpMPOq9HwAhXO0uAKHcC3Bw4QjRx6BAgAEAc'); object-fit: cover; width: 1349px; height:256px; opacity: 0; transform: translate3d(-4047px, 0px, 0px); transition-duration: 0ms;"></div>
                                    </div>
                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                </div>
                            </section>

                        </div>

                        <div class="col-sm-12 border border-secondary mb-2 mt-2">
                            <div class="container position-relative">
                                <!-- Breadcrumbs -->
                                <div class="text-center">
                                    <p class="mb-2"><a class="btn btn-lg btn-warining" href="{{ route('advertPricingPage') }}">Click here to enquire about this ad space</a></p>
                                    <p class="text-muted text-small">It's free! </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-6">
        <div class="container">

        </div>
    </section>
    @include('website.partials.footer')
    @include('website.partials.scripts')

    <script src="{{ asset('js/scripts/autoComplete.js')  }}" defer></script>
    <script src="{{ asset('js/scripts/places.js')  }}" defer></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAaO7YMMsG7XpogcCAP4xG4n-_-NYPDgO0&libraries=places"></script>
    {{-- <script type="module" src="{{ asset('botswanaservices/js/geoLocator.js')  }}"></script> --}}

    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>
    <script>
        var appVariables = {
            viewPLaceURL: '{{ route('GooglePlacesViewPlace ',': placeName ') }}';
        };

        var elems = Array.prototype.slice.call(document.querySelectorAll('.switch-btn'));
        elems.forEach(function(html) {
            var switchery = new Switchery(html);
        });

        const geocoder = new google.maps.Geocoder();
        var locationSwitchElement = document.querySelector('#my-location');
        const submitURL = $('#_form').data('url');
        var coordinates = {
            latitude: '',
            longitude: '',
        };
    </script>
    <script type="module" src="{{ asset('botswanaservices/js/searchAPI.js')  }}"></script>
    <script src="{{ asset('botswanaservices/js/geoLocator.js')  }}" defer></script>
</body>

</html>