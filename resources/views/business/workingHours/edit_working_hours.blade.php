<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>

    @include('layouts.partials.css-links')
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
                                <h4>{{ $business->name }}</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Working Hours</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('business.profile',$business->uuid) }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Edit Working Hours</h4>
                        </div>
                    </div>
                    <form class="_form" action="{{ route('business.updateWorkingHours',$business->uuid) }}" method="POST" role="form">
                        @csrf
                        <h4>Operating Hours</h4>
                        <div class="row">
                            @foreach ($daysOfTheWeek as $day)
                            @foreach($business->operatingHours as $dayOfOperation)
                            @if($day->id == $dayOfOperation->day_of_week_id)
                            <div class="col-md-6">
                                <div class="form-group form-check mb-6 ">
                                    <div class="row align-items-center form-check-readonly">
                                        <div class="col-3">
                                            <input type="checkbox" name="{{  strtolower($day->name) }}" value="{{ $dayOfOperation->id }}" class="form-check-input day-check" id="{{ strtolower($day->name) }}" {{ isset($dayOfOperation->opening_hours) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="{{ strtolower($day->name) }}">{{ $day->name }}</label>
                                        </div>
                                        <div class="col-3 pr-0">
                                            <input type="text" value="{{ isset($dayOfOperation->opening_hours) ? $dayOfOperation->opening_hours : '00:00' }}" name="{{ strtolower($day->name) }}_opening_hours" id="opening-hours-{{  strtolower($day->name) }}" class="form-control form-control-sm time-picker">
                                        </div>
                                        <div class="col-1 text-center px-0"></div>
                                        <div class="col-3 pl-0">
                                            <input type="text" value="{{ isset($dayOfOperation->closing_hours) ? $dayOfOperation->closing_hours : '00:00' }}" name="{{ strtolower($day->name) }}_closing_hours" id="closing-hours-{{ strtolower($day->name) }}" class="form-control form-control-sm time-picker">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endforeach
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-outline-primary">Save</button>
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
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
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>

</body>

</html>