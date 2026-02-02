<!DOCTYPE html>
<html lang="en">

<head>
    @include('website.partials.head')
</head>

<body style="padding-top: 72px;">
    @include('website.partials.header')
    <section class="pt-7 pb-5 d-flex align-items-end dark-overlay bg-cover" style="background-image: url('{{ asset('template/vendors/images/img1.jpg') }}');">
        <div class="container overlay-content">
            <div class="d-flex justify-content-between align-items-start flex-column flex-lg-row align-items-lg-end">
                <div class="text-white mb-4 mb-lg-0">

                    <h1 class="text-shadow verified" data-placeName="{{ $name }}">{{ $name  }}</h1>

                    <p><i class="fa-map-marker-alt fas mr-2"></i>Address</p>


                    <p class="mb-0 d-flex align-items-center">
                        @include('website.components._star_ratings',['averageRating' => 3.9])
                    </p>
                </div>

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
                                <h3 class="mb-3">About</h3>
                                <p class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Et, asperiores iusto! Iste maxime, dolore modi quos ad necessitatibus? Doloremque, assumenda explicabo? Quisquam autem dolores asperiores magnam molestiae saepe aperiam voluptas?</p>
                            </div>
                            <div class="card border-0 shadow mb-5">
                                <div class="card-header bg-gray-100 py-4 border-0">
                                    <div class="media align-items-center">
                                        <div class="media-body">
                                            <p class="subtitle text-sm text-success">Business Open</p>

                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- End About Listing -->
                        <!-- Categories  -->

                        <!-- End Categories -->
                        <!-- Google Map -->
                        {{-- <div class="col-sm-12">
                                <div class="text-block">
                                    <!-- Listing Location-->
                                    <h3 class="mb-4">Location</h3>
                                    <div class="map-wrapper-300 mb-3">

                                    </div>
                                  </div>
                            </div> --}}
                        <!-- End Google Map -->
                        <!-- Gallery -->
                        <div class="col-sm-12">
                            {{-- <div class="text-block">
                                <!-- Gallery-->
                                <h3 class="mb-4">Gallery</h3>
                                <div class="row gallery ml-n1 mr-n1">
                                    <div class="col-lg-4 col-6 px-1 mb-2"><a href="img/photo/restaurant-1515164783716-8e6920f3e77c.jpg"><img class="img-fluid" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/restaurant-1515164783716-8e6920f3e77c.jpg" alt="..."></a></div>
                                    <div class="col-lg-4 col-6 px-1 mb-2"><a href="img/photo/restaurant-1466978913421-dad2ebd01d17.jpg"><img class="img-fluid" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/restaurant-1466978913421-dad2ebd01d17.jpg" alt="..."></a></div>
                                    <div class="col-lg-4 col-6 px-1 mb-2"><a href="img/photo/restaurant-1477763858572-cda7deaa9bc5.jpg"><img class="img-fluid" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/restaurant-1477763858572-cda7deaa9bc5.jpg" alt="..."></a></div>
                                    <div class="col-lg-4 col-6 px-1 mb-2"><a href="img/photo/restaurant-1505275350441-83dcda8eeef5.jpg"><img class="img-fluid" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/restaurant-1505275350441-83dcda8eeef5.jpg" alt="..."></a></div>
                                    <div class="col-lg-4 col-6 px-1 mb-2"><a href="img/photo/restaurant-1508766917616-d22f3f1eea14.jpg"><img class="img-fluid" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/restaurant-1508766917616-d22f3f1eea14.jpg" alt="..."></a></div>
                                    <div class="col-lg-4 col-6 px-1 mb-2"><a href="img/photo/restaurant-1430931071372-38127bd472b8.jpg"><img class="img-fluid" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/restaurant-1430931071372-38127bd472b8.jpg" alt="..."></a></div>
                                </div>
                                </div> --}}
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

                                        <li class="mb-2"> <a class="text-gray-00 text-sm text-decoration-none" href="#"><i class="fa fa-phone mr-3"></i><span class="text-muted">Callphone</span></a></li>


                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fa fa-envelope mr-3"></i><span class="text-muted">Email</span></a></li>


                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fa fa-globe mr-3"></i><span class="text-muted">Website</span></a></li>


                                        <li class="mb-2"> <a class="text-blue text-sm text-decoration-none" href="#"><i class="fab fa-facebook mr-3"></i><span class="text-muted">Facebook</span></a></li>


                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fab fa-twitter mr-3"></i><span class="text-muted">Twitter</span></a></li>


                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fab fa-instagram mr-3"></i><span class="text-muted">Instagram</span></a></li>


                                        <li class="mb-2"> <a class=" text-sm text-decoration-none" href="#"><i class="fa fa-linkedin-square mr-3" aria-hidden="true"></i> <span class="text-muted">LinkedIn</span></a></li>

                                    </ul>
                                    <div class="text-center">
                                        {{-- <a class="btn btn-outline-primary btn-block" href="#">
                                            <i class="far fa-paper-plane mr-2"></i>Send a Message
                                        </a> --}}
                                    </div>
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


    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAaO7YMMsG7XpogcCAP4xG4n-_-NYPDgO0&libraries=places"></script>

    <script>
        /* function myMap() {

            var mapProp= {
                center:new google.maps.LatLng('22.79921','35.902122'),
                zoom:17,
            };
            var map = new google.maps.Map(document.getElementById("googleMap"),mapProp);
            } */
    </script>
    <script>
        $(() => {
            "use strict";

            var getPlaceDetails = () => {
                var placeName = $('verified').data('placeName');
                var country = 'Botswana';
                var request = {
                    query: placeName + ' ' + country,
                    fields: ["name", "rating", "formatted_address", "opening_hours", "geometry", "photos"],
                };

                //TODO

                let service = new google.maps.places.PlacesService($('#googleMap').get(0));
                var data = service.findPlaceFromQuery(request, (results, status) => {
                    if (status === google.maps.places.PlacesServiceStatus.OK && results) {
                        //TODO
                        //searchLoader.hide();
                        //return results;
                    } else {
                        //searchLoader.hide();
                    }
                });
            }

            getPlaceDetails();
        });
    </script>
</body>

</html>