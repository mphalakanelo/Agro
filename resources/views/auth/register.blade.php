<html>

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Botswana Services | Register</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('template/vendors/images/b-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/b-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/b-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('template/vendors/images/b-favicon.png') }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('template/vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/vendors/styles/icon-font.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/src/plugins/jquery-steps/jquery.steps.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/vendors/styles/style.css')}}">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>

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

<body class="login-page">
    <div class="login-header box-shadow">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="brand-logo">
                <a href="{{ route('landingPage') }}">
                    <img src="{{ asset('template/vendors/images/bts.png') }}" alt="">
                </a>
            </div>
            <div class="login-menu">
                <ul>
                    <li><a href="{{ route('login')}}">Login</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="register-page-wrap d-flex align-items-center flex-wrap justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-lg-7">
                    <img src="{{ asset('template/vendors/images/register-page-img.png') }}" alt="">
                </div>
                <div class="col-md-6 col-lg-5">
                    <div class="login-box bg-white box-shadow border-radius-10">
                        <div class="login-title">
                            <h2 class="text-center text-primary">Register an Account</h2>

                        </div>
                        <form class="_form" action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="field"><span class="text"><i class="icon-copy dw dw-user1"></i></span> Email or Cellphone</label>
                                        <input type="text" name="field" id="field" class="form-control form-control-lg" placeholder="">
                                        @if ($errors->has('field'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('field') }}</span>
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
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="password"><span class="text"><i class="dw dw-padlock1"></i></span> Password </label>
                                        <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="Password">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="password_confirmation"><span class="text"><i class="dw dw-padlock1"></i></span>Confirm Password </label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg" placeholder="Password">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="terms_and_conditions" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">I have read and agreed to the <a href="{{ route('termsOfUsePage') }}" target="_blank" rel="noopener noreferrer"><b><i style="color:blue;">terms of services</i></b></a> and <a href="http://" target="_blank" rel="noopener noreferrer"><b><i style="color:blue;"> privacy policy</i></b></a></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{--captcha--}}
                            <div class="form-group mt-3 mb-3">
                                <div class="captcha">
                                    <span>{!! captcha_img('flat') !!}</span>
                                    <button type="button" class="btn btn-danger" class="refresh-captcha" id="refresh-captcha">
                                        &#x21bb;
                                    </button>
                                </div>
                            </div>

                            <strong class="text text-danger">Captcha expires after 2 minutes</strong>
                            <div class="form-group mb-4">
                                <input id="captcha" type="text" class="form-control" placeholder="Enter Captcha" name="captcha">
                            </div>

                            @if ($errors->has('captcha'))
                            <span class="help-block">
                                <strong>{{ $errors->first('captcha') }}</strong>
                            </span>
                            @endif

                            {{--end of captcha--}}
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="input-group mb-0">
                                        <input class="btn btn-outline-primary btn-lg btn-block" type="submit" value="Create Account">
                                    </div>
                                    <div class="input-group mb-0">
                                        <a class="text text-info" href="{{ route('login') }}">Have an account..? Sign In</a>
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

                    field: {
                        required: true,
                        minlength: 8,
                        maxlength: 200,
                    },
                    password: {
                        required: true,
                        minlength: 6,
                    },
                    password_confirmation: {
                        required: true,
                        minlength: 6,
                        equalTo: "#password"
                    },
                    terms_and_conditions: {
                        required: true
                    },
                },
                messages: {
                    password: {
                        required: "Please provide a secure password",
                        minlength: "Password length must be longer than 6 characters",
                    },
                    password_confirmation: {
                        required: "Please confirm your password",
                        equalTo: "Your password and confirm password do not match"
                    },
                    terms_and_conditions: "Acknowledge that you have read our terms and conditions",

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

    <script type="text/javascript">
        setInterval(() => {
            $.ajax({
                type: 'GET',
                url: 'refresh-captcha',
                success: function(data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        }, 120000);
    </script>

</body>

</html>