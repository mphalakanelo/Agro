<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>

    @include('layouts.partials.css-links')
</head>

<body>

    @include('layouts.partials.pre-loader')

    @include('layouts.partials.header')

    @include('layouts.partials.sidebar')

    <div class="mobile-menu-overlay"></div>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                @include('layouts.partials.flash-message')
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="title">
                                <h4>{{ $branch->business->name }}</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Branch</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('business.profile',$branch->business->uuid) }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Edit Branch</h4>
                        </div>
                    </div>
                    <form class="form" action="{{ route('business.branch.update',base64_encode($branch->id)) }}" method="POST" role="form">
                        @csrf

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="label" for="location">
                                        Location
                                    </label>
                                    <select class="custom-select2 form-control form-control location" id="location" name="location" style="width:100% !important;">
                                        <option value="">Select One</option>
                                        @foreach($locations as $location)
                                        <option value="{{ $location->id }}" @if($location->id == $branch->location_id) selected @endif>{{ $location->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="label" for="street_name">
                                        Street Name
                                    </label>
                                    <input type="text" value="{{ $branch->street_name }}" name="street_name" id="street_name" class="form-control">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="label" for="plot_number">
                                        Plot Number
                                    </label>
                                    <input type="text" value="{{ $branch->plot_number }}" name="plot_number" id="plot_number" class="form-control">

                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="label" for="building_name">
                                        Building Name
                                    </label>
                                    <input type="text" value="{{ $branch->building_name }}" name="building_name" id="building_name" class="form-control">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="label" for="office_number">
                                        Office Number
                                    </label>
                                    <input type="text" value="{{ $branch->office_number }}" name="office_number" id="office_number" class="form-control">
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-outline-primary">Save</button>
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>

    @include('layouts.partials.scripts')
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.locationupdate_form').validate({
                ignore: [],
                rules: {

                    name: {
                        required: true,
                        minlength: 4,
                        maxlength: 15,
                    },

                },
                messages: {
                    name: {
                        required: "Please provide a First Name",

                    },

                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: function(form) {
                    form.submit(); // submit the form
                },

            });
        });
    </script>
</body>

</html>