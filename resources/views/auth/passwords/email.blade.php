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
                        <h6 class="mb-20">Enter your email or phone number to reset your password</h6>

                        <form method="POST" action="{{ route('confirmUserAccount') }}">
                            @csrf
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
                            {{-- <div class="input-group custom">
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            <div class="input-group-append custom">
                                <span class="input-group-text"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                            </div>
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                    </div> --}}
                    <div class="row align-items-center">
                        <div class="col-sm-12">
                            <div class="input-group mb-0">
                                <input class="btn btn-primary btn-lg btn-block" type="submit" value="Submit">
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="input-group mb-4 mt-4">
                                <div class="forgot-password"><a href="{{ route('login')}}">Already have an Account.?</a></div>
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
    <script src="{{ asset('template/vendors/scripts/core.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/script.min.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/process.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/layout-settings.js') }}"></script>
</body>

</html>