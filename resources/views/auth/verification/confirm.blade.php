<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>
    @include('layouts.partials.css-links')
    <!-- toast -->
    <link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">
    <style>
        .button-link {
            background: none;
            border: none;
        }
    </style>
</head>

<body>
    @include('layouts.partials.pre-loader')
    <div class="mobile-menu-overlay"></div>

    <div class="container mb-30 mt-30">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                @include('layouts.partials.flash-message')
                <div class="row">
                    <div class="col-sm-8 offset-md-2">
                        <!-- Default Basic Forms Start -->
                        <div class="pd-20 card-box mb-30">
                            <div class="clearfix">
                                <div class="pull-left">
                                    <h4 class="text-blue h4">Validate Acccount</h4>

                                </div>
                            </div>
                            <form class="_verify_account" data-url="{{ route('verify.activate',[$userId,$otpId,$openTime]) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label for="code">OTP Code</label>
                                                    <input class="form-control" type="text" id="code" name="code" placeholder="****">
                                                    <small class="text text-danger code-error"></small>
                                                    @if ($errors->has('code'))
                                                    <span class="help-block">
                                                        <span class="text-danger">{{ $errors->first('code') }}</span>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 ">
                                                <div class="form-group">
                                                    <button type="button" class="btn button-link" data-url="{{ route('resendOTPCode') }}" data-value="{{ $otpId }}"><span class="badge badge-primary">Re-Send Code</span></button>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 ">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-outline-primary btn-block btn-submit">Confirm</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>


                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @include('layouts.partials.scripts')



    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>

    <script>
        $(function() {
            "use strict";
            var _verifyAccountForm = $('._verify_account');
            var _resendOTP = $('.button-link');
            var _btnSubmit = $('.btn-submit');
            var _savingHtml = 'Checking OTP Code..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var _activatingAccountHtml = 'Activating Account..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var actionPost = _verifyAccountForm.data('url');



            async function postVerification(url = '', formData = {}) {

                const response = await fetch(url, {
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json, text-plain, */*",
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr('content')
                    },
                    method: 'POST',
                    body: JSON.stringify(formData),
                });

                if (!response.ok) {
                    //TODO
                    throw Error(response.statusText);
                }
                return response.json();
            }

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

            $(_btnSubmit).on('click', (e) => {
                e.preventDefault();

                var code = $('#code');
                $(code).addClass('');
                $('.code-error').text('');

                if (code.val() == '' || code.val() == null) {
                    $(code).addClass('form-control-warning');
                    $('.code-error').text('Provide OTP code');
                } else {
                    $(_btnSubmit).html(_savingHtml);
                    $(code).removeClass('form-control-warning');
                    $('.code-error').text('');
                    //TODO

                    const data = {
                        code: code.val(),
                    };


                    postVerification(actionPost, data)
                        .then(res => {

                           //TODO

                            setTimeout(() => {

                                if (res.code_ok) {
                                    code.val('');

                                    $.toast({
                                        heading: 'Success',
                                        text: res.message,
                                        icon: 'success',
                                        position: 'top-right',
                                        loader: true, // Change it to false to disable loader
                                        loaderBg: '#179248db' // To change the background
                                    });
                                    $('.code-error').text(res.message);
                                    $(code).addClass('form-control-success');
                                    window.location.href = res.redirect;
                                } else {
                                    $.toast({
                                        heading: 'Warning',
                                        text: res.message,
                                        icon: 'warning',
                                        position: 'top-right',
                                        loader: true, // Change it to false to disable loader
                                        loaderBg: '#179248db' // To change the background
                                    });
                                    $('.code-error').text(res.message);
                                    $(code).addClass('form-control-warning');

                                }
                                $(_btnSubmit).html('Confirm');

                            }, 2000);



                        }).catch(err => {
                            $(_btnSubmit).html('Confirm');
                            //TODO
                            $.toast({
                                heading: 'Error',
                                text: "Something Went wrong,please try again",
                                icon: 'error',
                                position: 'top-right',
                                loader: true, // Change it to false to disable loader
                                loaderBg: '#921717db' // To change the background
                            });
                        });
                }
            });

        });
    </script>

</body>

</html>