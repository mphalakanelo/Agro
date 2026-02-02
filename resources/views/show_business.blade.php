<!DOCTYPE html>
<html lang="en">

<head>
    @include('website.partials.head')
    <link rel="stylesheet" type="text/css" href="{{ asset('botswanaservices/css/showBusiness.css') }}">

    <style>
        div#modal_fade {
            color: #181616;
            opacity: 0.7;
        }

        div#modal_fade p {
            margin: 5%;
            font-weight: bold;
            color: #000000;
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
    @include('website.partials.header')
    <section class="pt-7 pb-5 d-flex align-items-end dark-overlay bg-cover" style="background-image: url('{{ asset('template/vendors/images/img1.jpg') }}');">
        <div class="container overlay-content">
            <div class="d-flex justify-content-between align-items-start flex-column flex-lg-row align-items-lg-end">
                <div class="text-white mb-4 mb-lg-0">
                    @if(isset($business->categories))
                    @foreach($business->categories as $category)
                    <div class="badge badge-pill badge-transparent px-3 py-2 mb-4">{{ ucfirst($category->name) }}</div>
                    @endforeach
                    @endif
                    <h1 class="text-shadow verified">{{ isset($business->name) ? ucfirst($business->name) : '' }}</h1>
                    @if(isset($business->branches))
                    @foreach($business->branches as $branch)
                    <p><i class="fa-map-marker-alt fas mr-2"></i>{{ isset($branch->plot_number) ? ucfirst($branch->plot_number) : '' }} {{ isset($branch->street_name) ? ucfirst($branch->street_name) : '' }} <span class="font-weight-bold"> {{ isset($branch->location_id) ? ucfirst($branch->location->name) : '' }} Botswana</p>
                    @endforeach
                    @endif

                    <p class="mb-0 d-flex align-items-center">

                        @include('website.components._star_ratings',['averageRating' => $business->averageRating()])
                        {{ count($business->businessRating) }} Reviews
                    </p>
                </div>
                <div class="calltoactions"><a class="btn btn-primary" href="#review_TO" onclick="$('#review_TO').collapse('show')" data-smooth-scroll="">Leave a Review</a></div>
            </div>
        </div>
    </section>
    <section class="py-6">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <!-- About col-->
                        <div class="col-sm-12">
                            <div class="text-block">

                                <!-- Modal for review reminder-->
                                <div class="modal fade " id="alrt">
                                    <div class="modal-dialog modal-sm" id="modal_fade" role="document">
                                        <form>
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <p>REMINDER</p>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="form-group">
                                                                <p>Satisfied with the business, Please leave a review...!!</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <div class="calltoactions"><a class="btn btn-primary" href="#review_TO" onclick="$('#review_TO').collapse('show'), $('#alrt').modal('hide');" data-smooth-scroll="">Leave a Review</a></div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <h3 class="mb-3">About</h3>
                                <p class="text-muted"> {!! isset($business->description) ? $business->description : '' !!} </p>
                            </div>
                            <div class="card border-0 shadow mb-3">
                                <div class="card-header bg-gray-100 py-4 border-0">
                                    <div class="media align-items-center">
                                        <div class="media-body">
                                            @if($businessOpen['is_open'])
                                            <p class="subtitle text-sm text-success">Business Open</p>
                                            <p id="closing-time"> Closes in {{ $businessOpen['closes_in']  }}</p>
                                            @else
                                            <p class="subtitle text-sm text-danger">Business Closed</p>
                                            <p>Opens In {{ $businessOpen['open_from']  }}</p>
                                            @endif
                                            <h4 class="mb-0">Weekly Schedule</h4>
                                        </div>
                                        <h2 class="text text-warning"><i class="fas fa-clock"></i></h2>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <table class="table text-sm mb-0">
                                        <tbody>
                                            @foreach ($business->operatingHours as $operatingHour)
                                            <tr>
                                                <th class="pl-0 border-0">{{ $operatingHour->workDay->name }}</th>
                                                @if ($operatingHour->opening_hours != null)
                                                <td class="pr-0 text-right border-0">{{ $operatingHour->opening_hours }} - {{ $operatingHour->closing_hours }}</td>
                                                @else
                                                <td class="pr-0 text-right text-danger border-0"><span> Closed </span></td>
                                                @endif
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- End About Listing -->
                        <!-- Categories  -->
                        <div class="col-sm-12">
                            <div class="text-block">
                                <h3 class="mb-4">Categories</h3>
                                <ul class="amenities-list list-inline">
                                    @if(isset($business->categories))
                                    @foreach($business->categories as $category)
                                    <li class="list-inline-item mb-3 badge badge-info rounded shadow-sm">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-circle bg-warning mr-2"><i class="fa fa-check"></i></div><span>{{ ucfirst($category->name) }}</span>
                                        </div>
                                    </li>
                                    @endforeach
                                    @endif

                                </ul>
                            </div>
                        </div>

                        <div class="col-sm-12">
                        </div>



                        <!-- Leave a review-->
                        <div class="col-sm-12" id="review_TO">
                            <div class="text-block">
                                <p class="subtitle text-sm text-primary">Reviews</p>
                            </div>
                            <div class="Rectangle-14">
                                <div class="mt-4 collapse show" id="leaveReview" tabindex="-1" style="outline: none;">

                                    <form class="ratingForm" id="ratingForm" data-url="{{ route('businessRating') }}">
                                        @csrf
                                        <div class="row">
                                            <input class="InputBase" type="text" name="first_name" id="firstname" placeholder="Enter your name">
                                            <div class="form-group">
                                                <label class="form-label" for="rating">Your rating *</label>
                                                <input name="rating" id="rating" type="number" value="5" class="rating" min=0 max=5 step=1 data-size="sm" data-ltr="true">
                                            </div>

                                            <br>
                                            <input class="InputBase" type="email" name="email" id="email" placeholder="Enter your  email">
                                            <br>
                                            <textarea class="InputBase2" rows="4" name="text" id="text" placeholder="Enter your review message"></textarea>

                                        </div>
                                        <div class="row">
                                            <button class="btn btn-primary" type="submit" id="sbtbutton">Post review</button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- End Leave a review -->

                        <!-- End Gallery -->
                        <div class="col-sm-12 ratings-display" data-url="{{ route('displayBusinessReviews') }}" data-uuid="{{ $business->uuid }}">

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="text-center">
                                {{-- <p><a class="text-secondary" href="#"> <i class="fa fa-heart"></i> Bookmark This Listing</a></p> --}}<span> {{ $business->pageView->count('business_id') }} people viewed this place </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card border-0 shadow mb-5">
                                <div class="card-header bg-gray-100 py-4 border-0">
                                    <div class="media align-items-center">
                                        <div class="media-body">
                                            <p class="subtitle text-sm text-primary">Drop Us a Line</p>
                                            <h4 class="mb-0">Contact</h4>
                                        </div>
                                        <h2 class="text text-info"><i class="fa fa-pencil" aria-hidden="true"></i></h2>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-4">
                                        @if(is_string($business->contacts->primary_cellphone))
                                        <li class="mb-2"> <a class="text-gray-00 text-sm text-decoration-none" href="tel:{{ $business->contacts->primary_cellphone }}"><i class="fa fa-phone mr-3"></i><span class="text-muted">{{ ($business->contacts->primary_cellphone != null) ? $business->contacts->primary_cellphone : '' }}</span></a></li>
                                        @endif
                                        @if(is_string($business->contacts->primary_email))
                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="mailto:{{$business->contacts->primary_email }}"><i class="fa fa-envelope mr-3"></i><span class="text-muted">{{ ($business->contacts->primary_email != null) ? $business->contacts->primary_email : '' }}</span></a></li>
                                        @endif
                                        @if(is_string($business->socialMedia->website))
                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fa fa-globe mr-3"></i><span class="text-muted">{{ ($business->socialMedia->website != null) ? $business->socialMedia->website : '' }}</span></a></li>
                                        @endif
                                        @if(is_string($business->socialMedia->facebook_url))
                                        <li class="mb-2"> <a class="text-blue text-sm text-decoration-none" href="#"><i class="fab fa-facebook mr-3"></i><span class="text-muted">{{ ($business->socialMedia->facebook_url != null) ? $business->socialMedia->facebook_url : '' }}</span></a></li>
                                        @endif
                                        @if(is_string($business->socialMedia->twitter_url))
                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fab fa-twitter mr-3"></i><span class="text-muted">{{ ($business->socialMedia->twitter_url != null) ? $business->socialMedia->twitter_url : '' }}</span></a></li>
                                        @endif
                                        @if(is_string($business->socialMedia->instagram_url))
                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fab fa-instagram mr-3"></i><span class="text-muted">{{ ($business->socialMedia->instagram_url != null) ? $business->socialMedia->instagram_url : '' }}</span></a></li>
                                        @endif
                                        @if(is_string($business->socialMedia->linkedin_urls))
                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fa fa-linkedin-square mr-3" aria-hidden="true"></i> <span class="text-muted">{{ ($business->socialMedia->linkedin_url != null) ? $business->socialMedia->linkedin_url : '' }}</< /span></a></li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div id="googleMap" style="width:100%;height:400px;"></div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>

    @include('website.partials.footer')
    @include('website.partials.scripts')
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
    <script src="{{ asset('template/src/plugins/bootstrap-star-rating/js/star-rating.js') }}" defer></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAaO7YMMsG7XpogcCAP4xG4n-_-NYPDgO0&callback=myMap" defer></script>

    <script>
        function myMap() {

            var mapProp = {
                center: new google.maps.LatLng('{!! $lat !!}', '{!! $lng !!}'),
                zoom: 17,
            };
            var map = new google.maps.Map(document.getElementById("googleMap"), mapProp);
        }
    </script>

    <script>
        function getReviews() {
            var ratingsDisplay = $('.ratings-display');
            const getURL = ratingsDisplay.data('url');
            var uuid = ratingsDisplay.data('uuid');
            //TODO

            $.get(getURL, {
                    uuid: uuid
                })
                .done((data, textStatus, xhr) => {
                    ratingsDisplay.empty();
                    ratingsDisplay.append(data.htmlOutput)
                })
                .fail((err) => {
                    console.error(err);
                });
        }
    </script>


    <script>
        $(document).ready(function() {

            getReviews();
            /*
             *rating initialization
             */
            var rating = $("#input-rating");
            rating.rating();

            setTimeout(function() {
                $('#alrt').modal('show')
            }, 30000);

            //rating form validation
            $('.ratingForm').validate({
                ignore: [],
                rules: {

                    first_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 30,

                    },
                    rating: {
                        required: true,
                    },
                    email: {
                        required: true,
                        minlength: 8,
                    },
                    text: {
                        required: true,
                        minlength: 5,
                        maxlength: 30,
                    },

                },
                messages: {
                    firstname: {
                        required: "Please provide a First Name",

                    },
                    rating: {
                        required: "Please provide a rating",

                    },
                    email: {
                        required: "Please provide an email",

                    },
                    text: {
                        required: "Please provide a review",

                    },

                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: function(form) {
                    //form.submit(); // submit the form
                    //TODO
                    const submitURL = $('#ratingForm').data('url');
                    var encodedId = "{{ $business->uuid }}";
                    //TODO

                    var firstname = $('#firstname').val();

                    //TODO

                    var rating = $('#rating').val();
                    //TODO

                    var email = $('#email').val();
                    //TODO

                    var text = $('#text').val();
                    //TODO


                    var btnsubmit = $('#sbtbutton');
                    $.ajax({
                        type: "POST",
                        url: submitURL,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token()}}'
                        },
                        data: {
                            encodedId: encodedId,
                            first_name: firstname,
                            rating: rating,
                            email: email,
                            text: text,
                        },
                        dataType: "JSON",
                        beforeSend: function() {
                            $(btnsubmit).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },

                        success: function(response) {

                            $(btnsubmit).text('Save');
                            $(".ratingForm")[0].reset();

                            $.toast({
                                heading: 'Success',
                                text: 'Rating has been sent.',
                                showHideTransition: 'slide',
                                icon: 'success'

                            });
                            $(btnsubmit).text('Post Review');
                            getReviews();

                            //TODO
                        },
                        error: function(err) {
                            $(btnsubmit).text('Post Review');
                            $.toast({
                                heading: 'Error',
                                text: 'Something went wrong, please try again.',
                                howHideTransition: 'slide',
                                icon: 'error'
                            });
                           //TODO

                        }
                    });
                },


            });
        });
    </script>

</body>

</html>