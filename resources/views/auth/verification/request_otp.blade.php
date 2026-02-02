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
</head>

<body>
    @include('layouts.partials.pre-loader')
    <div class="mobile-menu-overlay"></div>

    <div class="container mb-30 mt-30">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                @include('layouts.partials.flash-message')
                <div class="row">
                    <div class="col-md-8 col-sm-8 offset-md-2">
                        <div class="pd-20 card-box mb-30">
                            <div class="title">
                                <h4>Account Verification Steps</h4>
                            </div>
                            <ul class="">
                                <li class="">Select where you want recieve your verification code.</li>
                                <li class="">Enter the Verification code in the next page</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-8 offset-md-2">
                        <!-- Default Basic Forms Start -->
                        <div class="pd-20 card-box mb-30">
                            <div class="clearfix">
                                <div class="pull-left">
                                    <h4 class="text-blue h4">Request OTP Code</h4>
                                </div>
                            </div>
                            <form class="_request_otp" action="{{ route('verify.requestOTPCode') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <label class="weight-600">Send To</label>
                                                @if(isset(auth()->user()->email))
                                                <div class="custom-control custom-radio mb-5">
                                                    <input type="radio" id="email" value="{{ auth()->user()->email }}" name="send_to" class="custom-control-input">
                                                    <label class="custom-control-label" for="email">My Email : {{ auth()->user()->email }}</label>
                                                </div>
                                                @endif
                                                @if(isset(auth()->user()->cellphone))
                                                <div class="custom-control custom-radio mb-5">
                                                    <input type="radio" id="cellphone" value="{{ auth()->user()->cellphone }}" name="send_to" class="custom-control-input">
                                                    <label class="custom-control-label" for="cellphone">My Cellphone : {{ auth()->user()->cellphone }}</label>
                                                </div>
                                                @endif

                                            </div>

                                            <div class="col-md-12 col-sm-12 ">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-outline-primary btn-block btn-submit">Request OTP Code</button>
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



</body>

</html>