<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Botswana Services | Password Reset</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('template/vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('template/vendors/images/favicon-16x16.png') }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/style.css') }}">

</head>

<body>
    <div class="login-header box-shadow">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="brand-logo">
                <a href="login.html">
                    <img src="vendors/images/deskapp-logo.svg" alt="">
                </a>
            </div>
            <div class="login-menu">
                <ul>
                    <li><a href="{{ route('login')}}">Login</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('template/vendors/images/forgot-password.png') }}" alt="">
                </div>
                <div class="col-md-6">
                    <div class="login-box bg-white box-shadow border-radius-10">
                        <div class="login-title">
                            <h2 class="text-center text-primary">Reset Password</h2>
                            @include('layouts.partials.flash-message')
                        </div>
                        <h6 class="mb-20">Enter your new password, confirm and submit</h6>
                        <form method="POST" action="{{ route('ConfirmResetPassword',[$otpIdEncoded,$userIdEncoded]) }}">
                            @csrf
                            {{-- <div class="input-group custom">
								<input type="text" class="form-control form-control-lg" id="name" value="" placeholder="User name">
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-padlock1"></i></span>
								</div>
							</div> --}}
                            <div class="form-group">
                                <label>New Password</label>
                                <input class="form-control form-control-lg" type="password" name="password" id="password" placeholder="New Password">
                                <div class="text text-warning password-error " id="password-error"></div>
                                @if ($errors->has('password'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('password') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input class="form-control form-control-lg" type="password" name="password_confirmation" id="password_confirmation" placeholder="Re-Enter Password">
                                <div class="text text-warning password-confirmation-error " id="password-confirmation-error"></div>
                                @if ($errors->has('password_confirmation'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('password_confirmation') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="row align-items-center">
                                <div class="col-5">
                                    <div class="input-group mb-0">
                                        <!--
											use code for form submit
											<input class="btn btn-primary btn-lg btn-block" type="submit" value="Submit">
										-->

                                        <button type="submit" class="btn btn-primary btn-lg btn-block">Submit</button>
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
    <!-- js -->
    <script src="{{ asset('template/vendors/scripts/core.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/script.min.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/process.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/layout-settings.js') }}"></script>

    <script src="{{  asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script src="{{  asset('js/scripts/avatarUpload.js') }}" defer></script>
    <script src="{{  asset('template/src/plugins/cropperjs/dist/cropper.js') }}" defer></script>
</body>

</html>