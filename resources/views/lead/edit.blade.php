<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>

    @include('layouts.partials.css-links')

    <!-- switchery css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/src/plugins/switchery/switchery.min.css') }}">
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
                                <h4>Lead Create</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('lead.index') }}">Leads</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('lead.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Create New Lead</h4>

                        </div>
                    </div>
                    <form class="form leads_form" id="leads_form" action="{{ route('lead.update', $leads->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="firstname">First Name</label>
                            <input class="form-control valid" type="text" value="{{ $leads->firstname}}" name="firstname" placeholder="First Name">
                            @if ($errors->has('firstname'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('firstname')}}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input class="form-control valid" type="email" value="{{ $leads->email}}" name="email" placeholder="Email">
                            @if ($errors->has('email'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="cellnumber">Cell Number</label>
                            <input class="form-control valid" type="tel" value="{{ $leads->cellnumber}}" name="cellnumber" placeholder="Cell Number">
                            @if ($errors->has('cellnumber'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('cellnumber') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="businessname">Business Name</label>
                            <input class="form-control valid" type="text" value="{{ $leads->businessname}}" name="businessname" placeholder="Business Name">
                            @if ($errors->has('expires_after'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('businessname') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input class="form-control valid" type="text" value="{{ $leads->location}}" name="location" placeholder="Location">
                            @if ($errors->has('location'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('location') }}</span>
                            </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" id="btnsubmit_leads">Save</button>
                            <button type="reset" class="btn btn-primary" id="reset">Cancel</button>
                        </div>
                    </form>
                </div>

            </div>
            @include('layouts.partials.footer')
        </div>

    </div>


    @include('layouts.partials.scripts')
    <!-- switchery js -->
    {{-- <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script> --}}
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.leads_form').validate({
                ignore: [],
                rules: {

                    firstname: {
                        required: true,
                        minlength: 5,
                        maxlength: 30,

                    },
                    email: {
                        required: true,
                    },
                    cellnumber: {
                        required: true,
                        minlength: 8,
                    },
                    businessname: {
                        required: true,
                        minlength: 5,
                        maxlength: 30,
                    },
                    location: {
                        required: true,
                        minlength: 5,
                        maxlength: 30,
                    },


                },
                messages: {
                    firstname: {
                        required: "Please provide a First Name",

                    },
                    cellphone: {
                        required: "Please provide a Cell Number ",

                    },
                    businessname: {
                        required: "Please provide a First Name",

                    },
                    location: {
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
                }
            });
        });
    </script>
</body>

</html>