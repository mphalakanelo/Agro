<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Botswana Services | Verify OTP</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('template/vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('template/vendors/images/favicon-16x16.png') }}">

    <meta name="_token" content="{{ csrf_token() }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('template/vendors/images/b-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/b-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/b-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('template/vendors/images/b-favicon.png') }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/style.css') }}">
    <link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">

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
                            <h2 class="text-center text-primary">Account Verfication</h2>
                        </div>
                        <h6 class="mb-20">Enter OTP Code, confirm and submit</h6>
                        <form method="POST" action="{{route('submitOTPCode',[$otpIdEncoded,$userIdEncoded,$openTime])}}">
                            @csrf
                            <div class="form-group">
                                <label for="otp"><span class="text"><i class="icon-copy dw dw-password"></i></span> OTP Code</label>
                                <input type="text" name="otp" id="otp" class="form-control form-control-lg" placeholder="">
                                @if ($errors->has('otp'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('otp') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="col-md-12 col-sm-12 ">
                                <div id="timer-content">Time left = <span id="timer"></span></div>
                                <div class="form-group">
                                    <button type="button" class="btn button-link" data-url="{{ route('resendOTPCode') }}" data-value="{{ $otpIdEncoded }}"><span class="badge badge-primary">Re-Send Code</span></button>
                                </div>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-sm-12">
                                    <div class="input-group mb-0">
                                        <input class="btn btn-primary btn-lg btn-block btn-validate-otp" type="submit" value="Submit">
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
    <script src="{{ asset('template/vendors/scripts/script.min.js') }}" defer></script>
    <script src="{{ asset('template/vendors/scripts/process.js') }}" defer></script>
    <script src="{{ asset('template/vendors/scripts/layout-settings.js') }}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script>
        $(function() {
            "use strict";
            let timerOn = true;
            $('#timer-content').hide();

            var _resendOTP = $('.button-link');
            _resendOTP.on('click', () => {
                $(_resendOTP).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                var url = $('.button-link').data('url');
                var value = $('.button-link').data('value');

                const data = {
                    value: value
                };
                //TODO
                fetch(url, {
                        method: 'POST', // or 'PUT'
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json, text-plain, */*",
                            "X-Requested-With": "XMLHttpRequest",
                            "X-CSRF-TOKEN": $('meta[name="_token"]').attr('content')
                        },
                        body: JSON.stringify(data),
                    })
                    .then(response => response.json())
                    .then(data => {
                        $(_resendOTP).html('<span class="badge badge-primary">Re-Send Code</span>');
                        $.toast({
                            heading: 'Success',
                            text: data.message,
                            icon: 'success',
                            position: 'top-right',
                            loader: true, // Change it to false to disable loader
                            loaderBg: '#179248db' // To change the background

                        });
                        $('#timer-content').show();
                        _resendOTP.hide();
                        _resendOTP.prop('disabled', true);
                        timer(data.timeoutValue);
                        //TODO
                    })
                    .catch((error) => {
                        $(_resendOTP).text('re_send_code');
                        $.toast({
                            heading: 'Error',
                            text: error,
                            icon: 'error',
                            position: 'top-right',
                            loader: true, // Change it to false to disable loader
                            loaderBg: '#179248db' // To change the background
                        });

                        console.error('Error:', error);
                    });
            });


            function timer(remaining) {
                var m = Math.floor(remaining / 60);
                var s = remaining % 60;

                m = m < 10 ? '0' + m : m;
                s = s < 10 ? '0' + s : s;
                document.getElementById('timer').innerHTML = m + ':' + s;
                remaining -= 1;

                if (remaining >= 0 && timerOn) {
                    setTimeout(function() {
                        timer(remaining);
                    }, 1000);
                    return;
                }

                if (!timerOn) {
                    // Do validate stuff here


                    //TODO

                    return;
                } else {
                    // Do timeout stuff here
                    //TODO
                    $('#timer-content').hide();
                    $('.btn-validate-otp').prop('disabled', false);
                    _resendOTP.show();
                    _resendOTP.prop('disabled', false);

                }

            }

        });
    </script>
</body>

</html>