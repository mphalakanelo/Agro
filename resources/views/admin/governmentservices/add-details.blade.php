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

    <!-- toast -->
    <link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">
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
                                    <li class="breadcrumb-item"><a href="">Government Ministry Details</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="" role="button">
                                Back
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <form method="post" action="{{route('admin.government_services.addService')}}">
                    @csrf
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Government Service Details</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input class="form-control" type="text" id="name" name="name" value="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Services Offering</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="label" for="category">
                                        Business Category/Industry <small class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Click box to search</small>
                                    </label>
                                    <select class="custom-select2 form-control category" id="category" multiple="multiple" name="category[]" style="width:100% !important;">
                                        <option value="">Select Industry/Service</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('category'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('category') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Contact Information</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="telephone">Telephone</label>
                                    <input class="form-control" type="text" id="telephone" name="telephone" value="">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="mail">Mail</label>
                                    <input class="form-control" type="text" id="mail" name="mail" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="postal_address">Postal Address</label>
                                    <input class="form-control" type="text" id="postal_address" name="postal_address" value="">
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Address</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="plot_number">Plot Number</label>
                                    <input class="form-control" type="text" id="plot_number" name="plot_number" value="">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="location_id">Location</label>
                                    <input class="form-control" type="text" id="location_id" name="location_id" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="building_name">Building Name</label>
                                    <input class="form-control" type="text" id="building_name" name="building_name" value="">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="office_number">Office Number</label>
                                    <input class="form-control" type="text" id="office_number" name="office_number" value="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Operating Hours</h4>
                            </div>
                        </div>
                        <div class="row">
                            @foreach ($daysOfTheWeek as $day)
                            <div class="col-md-6">
                                <div class="form-group form-check mb-6 ">
                                    <div class="row align-items-center form-check-readonly">
                                        <div class="col-3">
                                            <input type="checkbox" name="{{  strtolower($day->name) }}" class="form-check-input day-check" id="{{ strtolower($day->name) }}" checked="">
                                            <label class="form-check-label" for="{{ strtolower($day->name) }}">{{ $day->name }}</label>
                                        </div>
                                        <div class="col-3 pr-0">
                                            <input type="text" value="08:00" name="{{ strtolower($day->name) }}_opening_hours" id="opening-hours-{{  strtolower($day->name) }}" class="form-control form-control-sm time-picker">
                                        </div>
                                        <div class="col-1 text-center px-0">-</div>
                                        <div class="col-3 pl-0">
                                            <input type="text" value="17:00" name="{{ strtolower($day->name) }}_closing_hours" id="closing-hours-{{ strtolower($day->name) }}" class="form-control form-control-sm time-picker">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pd-20 card-box mb-30">
                        <div class="form-group">
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                            <button type="submit" class="btn btn-primary btnContacts">Save</button>
                        </div>
                    </div>
                </form>
            </div>
            @include('layouts.partials.footer')
        </div>

    </div>


    @include('layouts.partials.scripts')
    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>

    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script>
        $(document).ready(function() {

            var switchElement = document.querySelector('.switch-btn');
            var init = new Switchery(switchElement);
        });
    </script>

</body>

</html>