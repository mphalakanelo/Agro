<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Botswana Services | Forgot Password</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('template/vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('template/vendors/images/favicon-16x16.png') }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    {{-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"> --}}
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/style.css') }}">


    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
</head>

<body class="login-page">
    <div class="login-header box-shadow">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="brand-logo">
                <a href="login.html">
                    <img src="vendors/images/deskapp-logo.svg" alt="">
                </a>
            </div>
            <div class="login-menu">
                <ul>
                    <li><a href="{{ route('register')}}">Register</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-lg-7">
                    <img src="{{ asset('template/vendors/images/login-page-img.png') }}" alt="">
                </div>
                <div class="col-md-6 col-lg-5">
                    <div class="login-box bg-white box-shadow border-radius-10">
                        <div class="login-title">
                            <h2 class="text-center text-primary">Forgot Password</h2>
                            @include('layouts.partials.flash-message')
                        </div>
                        <h6 class="mb-20">Enter your email or cellphone address to reset your password</h6>

                        <form class="_form" method="POST" action="{{ route('resetWithOtp') }}">
                            @csrf
                            <div class="input-group custom">
                                <input id="field" type="text" name="field" class="form-control form-control-lg" placeholder="">
                                <div class="input-group-append custom">
                                    @if ($errors->has('field'))
                                    <span class="help-block">
                                        <span class="input-group-text"><i class="fa fa-envelope-o" aria-hidden="true"></i>{{ $errors->first('field') }}</span>
                                    </span>
                                    @endif
                                    @if ($errors->has('cellphone'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('cellphone') }}</span>
                                    </span>
                                    @endif
                                    @if ($errors->has('email'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('email') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-sm-12">
                                    <div class="input-group mb-0">
                                        <input class="btn btn-primary btn-lg btn-block" type="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- js -->
    <script src="{{ asset('template/src/plugins/jquery/dist/jquery.min.js')}}"></script>
    <script src="{{ asset('template/vendors/scripts/core.js')}}"></script>
    <script src="{{ asset('template/vendors/scripts/script.min.js')}}" defer></script>
    <script src="{{ asset('template/vendors/scripts/process.js')}}" defer></script>
    <script src="{{ asset('template/vendors/scripts/layout-settings.js')}}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/additional-methods.min.js')}}" defer></script>
    <script>
        $(function() {

            jQuery.validator.addMethod("bwcellphone", function(value, element) {
                // allow any non-whitespace characters as the host part
                return this.optional(element) || /^[7][0-9]{7}$/.test(value);
            }, 'Please enter a valid Botswana phone number.');

            $('._form').validate({
                ignore: [],
                rules: {

                    email: {
                        required: true,
                        email: true,
                    },
                    cellphone: {
                        required: true,
                        bwcellphone: true,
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