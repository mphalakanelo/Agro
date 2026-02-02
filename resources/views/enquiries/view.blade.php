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

    {{-- select 2 --}}
    <link rel="stylesheet" href="{{ asset('template/src/plugins/select2/dist/css/select2.min.css') }}">

    <!-- toast -->
    <link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">

    <!-- style to create vertical line -->
    <style>
        @media screen and (min-width: 0px) and (max-width: 580px) {
            .vertical {
                display: none;
            }

            /* hide it on small screens */
        }

        .vertical {
            border-left: 1px solid black;
            height: 200px;
            margin-left: 5%;
            margin-right: 5%;
            left: 50%;
        }
    </style>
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
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="">Enquiry Details</a></li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('enquiries.index') }}" role="button">
                                Back
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Default Basic Card Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Enquiry Details</h4>
                        </div>
                    </div>
                    <div class="row p-2">
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col-sm-12 m-2">
                                    <h6><strong>Subject</strong></h6>
                                    <p>{{$enquiries->subject}}</p>

                                </div>
                                <div class="col-sm-12 m-2">
                                    <h6><strong>Message</strong></h6>
                                    <p>{{$enquiries->message}}</p>
                                </div>
                                <div class="col-sm-12 m-2">
                                    <h6><strong>Enquiry Type</strong></h6>
                                    <p>{{isset($enquiries->enquiryType) ? $enquiries->enquiryType->name : 'Not Assigned' }} </p>
                                </div>
                            </div>
                        </div>

                        <div class="vertical"></div>

                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col-sm-12 m-2">
                                    <h6><strong>Client Names</strong></h6>
                                    <p>{{$enquiries->firstname}} {{$enquiries->lastname}}
                                </div>
                                <div class="col-sm-12 m-2">
                                    <h6><strong>Client Email</strong></h6>
                                    {{-- <p>{{$enquiries->email}}</p>--}}
                                    <a href="mailto:{{$enquiries->email}}">{{$enquiries->email}}</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>
        @include('layouts.partials.footer')
    </div>
    @include('layouts.partials.scripts')
    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
</body>

</html>