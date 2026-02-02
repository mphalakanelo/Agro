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
                                <h4>Promotions</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('promotions.index') }}">Promotions</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('promotions.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>

                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Edit Promotion</h4>
                        </div>
                    </div>
                    <form class="form" action="{{ route('promotions.update',$promotions->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Business/Company Name</label>
                            <input class="form-control name" value="{{  isset($promotions->businessname) ? $promotions->businessname : '' }}" type="name" id="name" name="name">
                            <div class="text text-warning name-error " id="name-error"></div>
                            @if ($errors->has('name'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('name') }}</span>
                            </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="name">Validity</label>
                            <input class="form-control validity" value="{{  isset($promotions->validity) ? $promotions->validity : '' }}" type="name" id="name" name="name">
                            <div class="text text-warning name-error " id="name-error"></div>
                            @if ($errors->has('validity'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('validity') }}</span>
                            </span>
                            @endif
                        </div>



                        {{-- <div class="row">
                            <div class="col-md-4 col-lg-3 col-xs-12 mt-2 mb-2 ">
                                <img src="{{ is_string($promotions->image) ? Storage::disk('s3')->url($promotions->image) : 'https://via.placeholder.com/150' }}" alt="" srcset="">
                        {{-- <div  class="card-box pd-20 mb-20 hover-bg-primary shadow rounded"
                                style="background-image: url('')">
                                </div>
                            </div>
                        </div>--}}
                        {{-- <div class="row"> --}}
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="reset" class="btn btn-secondary">Cancel</button>
                                    <button type="submit" class="btn btn-outline-primary">Save</button>
                                </div>
                            </div>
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
</body>

</html>