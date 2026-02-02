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
                <form class="ministerForm" id="ministerForm">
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
                                    <input class="form-control" type="text" id="name" name="name" value="{{$services->name}}">
                                </div>
                            </div>
                        </div>

                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Services Offering</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <label class="label" for="category">
                                    Business Category/Industry <small class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Click box to search</small>
                                </label>
                            </div>
                        </div>
                        <div class="row">

                            @foreach($services->governmentServiceCategory as $category)
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control" type="text" value="{{ $category->governmentCategory->name }}">
                                </div>
                            </div>
                            @endforeach
                            @if ($errors->has('category'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('category') }}</span>
                            </span>
                            @endif
                        </div>

                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Contact Information</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="telephone">Telephone</label>
                                    <input class="form-control" type="text" id="telephone" name="telephone" value="{{$services->governmentserviceContactInformation->telephone}}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="mail">Mail</label>
                                    <input class="form-control" type="text" id="mail" name="mail" value="{{$services->governmentserviceContactInformation->mail}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="postal_address">Postal Address</label>
                                    <input class="form-control" type="text" id="postal_address" name="postal_address" value="{{$services->governmentserviceContactInformation->postal_address}}">
                                </div>
                            </div>
                        </div>

                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Address</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="plot_number">Plot Number</label>
                                    <input class="form-control" type="text" id="plot_number" name="plot_number" value="{{$services->governmentServiceAddress->plot_number}}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="location_id">Location</label>
                                    <input class="form-control" type="text" id="location_id" name="location_id" value="{{$services->governmentServiceAddress->location_id}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="building_name">Building Name</label>
                                    <input class="form-control" type="text" id="building_name" name="building_name" value="{{$services->governmentServiceAddress->building_name}}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="office_number">Office Number</label>
                                    <input class="form-control" type="text" id="office_number" name="office_number" value="{{$services->governmentServiceAddress->building_name}}">
                                </div>
                            </div>
                        </div>
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Operating Hours</h4>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-check mb-6 ">
                                    <div class="row align-items-center form-check-readonly">
                                        <table class="table text-sm mb-0">
                                            <tbody>
                                                @foreach ($services->governmentServiceOperatingHours as $operatingHour)
                                                <tr>
                                                    <th class="pl-0 border-0">{{ $operatingHour->openDay->name }}</th>
                                                    @if ($operatingHour->opening_hour != null)
                                                    <td class="pr-0 text-right border-0">{{$operatingHour->opening_hour }} - {{ $operatingHour->closing_hour }}</td>
                                                    @else
                                                    <td class="pr-0 text-right text-danger border-0"><span> Closed </span></td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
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

    <script src="{{ asset('template/src/plugins/select2/dist/js/select2.min.js') }}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script>
        $(document).ready(function() {

            var switchElement = document.querySelector('.switch-btn');
            var init = new Switchery(switchElement);
        });
    </script>

    <script>
        $(function() {

            "use strict";
            //html
            var savingHtml = 'Saving..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var saveText = 'Save';

            //select2

            $('.category').select2();
            //buttons

            var btnMinister = $('.btnMinister');
            var btnContacts = $('.btnContacts');


            //form id
            var ministerForm = $('#ministerForm');
            var contactsForm = $('#contactsForm');

            btnMinister.on('click', (e) => {
                e.preventDefault();
                //TODO
                var firstname = $('#firstname');
                var lastname = $('#lastname');
                var salutation = $('#salutation');

                var postURL = ministerForm.data('url');
                //TODO

                var formData = {
                    firstname: firstname.val(),
                    lastname: lastname.val(),
                    salutation: salutation.val(),
                };
                //TODO

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnMinister.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btnMinister.html(saveText);
                        $.toast({
                            heading: 'Successfully added the minister ',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnMinister.html(saveText);
                        $.toast({
                            heading: 'Minister already there, delete or edit minister details',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })
            });


            btnContacts.on('click', (e) => {
                e.preventDefault();
                //TODO
                var box = $('#box');
                var plot_number = $('#plot_number');
                var location = $('#location');

                var postURL = contactsForm.data('url');
                //TODO

                var formData = {
                    box: box.val(),
                    plot_number: plot_number.val(),
                    location: location.val(),
                };

                //TODO

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnMinister.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btnMinister.html(saveText);
                        $.toast({
                            heading: 'Successfully added contact details',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnMinister.html(saveText);
                        $.toast({
                            heading: 'Contact details already exists',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })

            });
        });
    </script>
</body>

</html>