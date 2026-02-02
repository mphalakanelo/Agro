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
                                <h4>Advert Create</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.advertype.index') }}">Adverts</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.advertype.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Create New Advert</h4>

                        </div>
                    </div>
                    <form class="advert_form" action="{{ route('admin.advertype.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="width">Width</label>
                            <input class="form-control" type="text" id="width" name="width" placeholder="Add Width">
                            @if ($errors->has('width'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('width') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="height">Height</label>
                            <input class="form-control" type="text" id="height" name="height" placeholder="Add Height">
                            @if ($errors->has('height'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('height') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="web_page">Web Link</label>
                            <input class="form-control" type="text" id="web_page" name="web_page" placeholder="Add Link">
                            @if ($errors->has('web_page'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('web_page') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="pricing">Price</label>
                            <input class="form-control" type="text" id="price" name="pricing" placeholder="Price">
                            @if ($errors->has('price'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('pricing') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="expires_after">Expires</label>
                            <input class="form-control" type="text" id="expires_after" name="expires_after" placeholder="Expiry Date">
                            @if ($errors->has('expires_after'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('expires_after') }}</span>
                            </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>

            </div>
            @include('layouts.partials.footer')
        </div>

    </div>


    @include('layouts.partials.scripts')
    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>



    <script>
        $(document).ready(function() {

            var switchElement = document.querySelector('.switch-btn');
            var init = new Switchery(switchElement);
        });
    </script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.advert_form').validate({
                ignore: [],
                rules: {

                    width: {
                        required: true,

                    },
                    height: {
                        required: true,

                    },
                    web_page: {
                        required: true,
                        minlength: 11,
                        maxlength: 1000,
                    },
                    price: {
                        required: true,

                    },
                    expires_after: {
                        required: true,

                    },

                },
                messages: {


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