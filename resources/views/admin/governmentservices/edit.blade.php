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

                <form class="detailsForm" id="detailsForm">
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
                                    <input class="form-control" type="text" value="{{$service->name}}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btnDetails">Update</button>
                        </div>
                    </div>
                </form>
                <form class="categoryForm" data-url=" {{ route('admin.government_services.updateCategory', (isset($service->id) ? $service->id : '') ) }}">
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Services Categories</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="label" for="category">
                                        Category Name
                                    </label>
                                    <select class="custom-select2 chosen-select form-control category" data-style="btn-primary" id="category" multiple="multiple" name="category[]" style="width:100% !important;">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                        @if (is_array($selectedCategory))
                                        <option value="{{ $category->id }}" @if(in_array($category->id, $selectedCategory)) selected @endif>{{ $category->name }}</option>
                                        @endif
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
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btnUpdateCategory">Update</button>
                        </div>
                    </div>
                </form>
                <form class="contactInforForm" id="contactInforForm">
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
                                    <input class="form-control" type="text" value="{{$service->governmentserviceContactInformation->telephone}}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="mail">Mail</label>
                                    <input class="form-control" type="text" value="{{$service->governmentserviceContactInformation->mail}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="postal_address">Postal Address</label>
                                    <input class="form-control" type="text" value="{{$service->governmentserviceContactInformation->postal_address}}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btncontactInfor">Update</button>
                        </div>
                    </div>
                </form>
                <form class="addressForm" id="addressForm">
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
                                    <input class="form-control" type="text" value="{{$service->governmentServiceAddress->plot_number}}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="location_id">Location</label>
                                    <input class="form-control" type="text" value="{{$service->governmentServiceAddress->location_id}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="building_name">Building Name</label>
                                    <input class="form-control" type="text" value="{{$service->governmentServiceAddress->building_name}}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="office_number">Office Number</label>
                                    <input class="form-control" type="text" value="{{$service->governmentServiceAddress->office_number}}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btnAddress">Update</button>
                        </div>
                    </div>
                </form>
                <form>
                    <div class="pd-20 card-box mb-30">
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
                                                @foreach ($service->governmentServiceOperatingHours as $operatingHour)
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
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btnoperatingHours">Update</button>
                        </div>
                    </div>
                </form>

            </div>
            @include('layouts.partials.footer')
        </div>

    </div>

    @include('admin.governmentservices.components.update-operating-hours-modal')
    @include('admin.governmentservices.components.update-address-modal')
    @include('admin.governmentservices.components.update-contact-infor-modal')
    @include('admin.governmentservices.components.update-details-modal')

    @include('layouts.partials.scripts')
    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/select2/dist/js/select2.min.js') }}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>

    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>


    <script>
        $(function() {

            "use strict";
            //html
            var savingHtml = 'Saving..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var saveText = 'Save';

            //select2

            $('.category').select2();

            //buttons

            var btnUpdateOperatingHours = $('.btnUpdateOperatingHours');
            var btnAddress = $('.btnUpdateAddress');
            var btncontactInfor = $('.btnUpdateContact');
            var btnUpdateCategory = $('.btnUpdateCategory');
            var btnDetails = $('.btnUpdateDetails');

            //form id
            var operatingHoursForm = $('#update-operating-hours-form');
            var addressForm = $('#update-address-form');
            var contactInforForm = $('#update-contact-infor-form');
            var categoryForm = $('.categoryForm');
            var detailsForm = $('#update-details-form');

            $(document).on('click', '.btnoperatingHours', function(e) {
                e.preventDefault();

                $('#update-operating-hours-modal').modal('show');
                //TODO
            });

            $(document).on('click', '.btnAddress', function(e) {
                e.preventDefault();

                $('#update-address-modal').modal('show');
                //TODO
            });

            $(document).on('click', '.btncontactInfor', function(e) {
                e.preventDefault();

                $('#update-contact-infor-modal').modal('show');
                //TODO
            });

            $(document).on('click', '.btnCategory', function(e) {
                e.preventDefault();

                $('#update-category-modal').modal('show');
                //TODO
            });

            $(document).on('click', '.btnDetails', function(e) {
                e.preventDefault();

                $('#update-details-modal').modal('show');
                //TODO
            });

            btnUpdateOperatingHours.on('click', (e) => {
                e.preventDefault();
                //TODO


                var monday = $('#monday');
                var monday_opening_hours = $('#monday_opening_hours');
                var monday_closing_hours = $('#monday_closing_hours');

                var tuesday = $('#tuesday');
                var tuesday_opening_hours = $('#tuesday_opening_hours');
                var tuesday_closing_hours = $('#tuesday_closing_hours');

                var wednesday = $('#wednesday');
                var wednesday_opening_hours = $('#wednesday_opening_hours');
                var wednesday_closing_hours = $('#wednesday_closing_hours');

                var thursday = $('#thursday');
                var thursday_opening_hours = $('#thursday_opening_hours');
                var thursday_closing_hours = $('#thursday_closing_hours');

                var friday = $('#friday');
                var friday_opening_hours = $('#friday_opening_hours');
                var friday_closing_hours = $('#friday_closing_hours');

                var saturday = $('#saturday');
                var saturday_opening_hours = $('#saturday_opening_hours');
                var saturday_closing_hours = $('#saturday_closing_hours');

                var sunday = $('#sunday');
                var sunday_opening_hours = $('#sunday_opening_hours');
                var sunday_closing_hours = $('#sunday_closing_hours');



                //var opening_hours;
                //r closing_hours;

                var weekDays = {
                    monday: {
                        on: true,
                        opening_hours: null,
                        closing_hours: null,
                    },
                    tuesday: {
                        on: true,
                        opening_hours: null,
                        closing_hours: null,
                    },
                    wednesday: {
                        on: true,
                        opening_hours: null,
                        closing_hours: null,
                    },
                    thursday: {
                        on: true,
                        opening_hours: null,
                        closing_hours: null,
                    },
                    friday: {
                        on: true,
                        opening_hours: null,
                        closing_hours: null,
                    },
                    saturday: {
                        on: true,
                        opening_hours: null,
                        closing_hours: null,
                    },
                    sunday: {
                        on: true,
                        opening_hours: null,
                        closing_hours: null,
                    },

                };

                //weekDays = JSON.stringify({ 'list': weekDays });

                if (monday.prop("checked") == true) {
                    weekDays.monday.opening_hours = monday_opening_hours.val();
                    weekDays.monday.closing_hours = monday_closing_hours.val();

                } else {
                    weekDays.monday.on = false
                }

                if (tuesday.prop("checked") == true) {
                    weekDays.tuesday.opening_hours = tuesday_opening_hours.val();
                    weekDays.tuesday.closing_hours = tuesday_closing_hours.val();

                } else {
                    weekDays.tuesday.on = false
                }

                if (wednesday.prop("checked") == true) {

                    weekDays.wednesday.opening_hours = wednesday_opening_hours.val();
                    weekDays.wednesday.closing_hours = wednesday_closing_hours.val();

                } else {
                    weekDays.wednesday.on = false
                }


                if (thursday.prop("checked") == true) {
                    weekDays.thursday.opening_hours = thursday_opening_hours.val();
                    weekDays.thursday.closing_hours = thursday_closing_hours.val();

                } else {
                    weekDays.thursday.on = false
                }


                if (friday.prop("checked") == true) {
                    weekDays.friday.opening_hours = friday_opening_hours.val();
                    weekDays.friday.closing_hours = friday_closing_hours.val();

                } else {
                    weekDays.friday.on = false
                }

                if (saturday.prop("checked") == true) {
                    weekDays.saturday.opening_hours = saturday_opening_hours.val();
                    weekDays.saturday.closing_hours = saturday_closing_hours.val();

                } else {
                    weekDays.saturday.on = false
                }

                if (sunday.prop("checked") == true) {
                    weekDays.sunday.opening_hours = sunday_opening_hours.val();
                    weekDays.sunday.closing_hours = sunday_closing_hours.val();

                } else {
                    weekDays.sunday.on = false
                }

                //TODO

                var postURL = operatingHoursForm.data('url');
                //TODO

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: weekDays,
                    beforeSend: function() {
                        btnUpdateOperatingHours.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btnUpdateOperatingHours.html(saveText);
                        $.toast({
                            heading: 'Successfully updated the opening hours ',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnUpdateOperatingHours.html(saveText);
                        $.toast({
                            heading: 'Couldnt update the opening hours, try again later',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })
            });

            btnAddress.on('click', (e) => {
                e.preventDefault();
                //TODO
                var plot_number = $('#plot_number');
                var building_name = $('#building_name');
                var location_id = $('#location_id');
                var office_number = $('#office_number');

                var postURL = addressForm.data('url');
                //TODO

                var formData = {
                    building_name: building_name.val(),
                    plot_number: plot_number.val(),
                    location_id: location_id.val(),
                    office_number: office_number.val(),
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
                        btnAddress.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btnAddress.html(saveText);
                        $.toast({
                            heading: 'Successfully added address details',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnAddress.html(saveText);
                        $.toast({
                            heading: 'Couldnt update address details',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })

            });

            btncontactInfor.on('click', (e) => {
                e.preventDefault();
                //TODO
                var telephone = $('#telephone');
                var mail = $('#mail');
                var postal_address = $('#postal_address');

                var postURL = contactInforForm.data('url');
                //TODO

                var formData = {
                    telephone: telephone.val(),
                    mail: mail.val(),
                    postal_address: postal_address.val(),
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
                        btncontactInfor.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btncontactInfor.html(saveText);
                        $.toast({
                            heading: 'Successfully added contact details',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btncontactInfor.html(saveText);
                        $.toast({
                            heading: 'Couldnt update Contact details',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })

            });

            btnUpdateCategory.on('click', (e) => {
                e.preventDefault();
                //TODO
                var category = $('#category');

                var postURL = categoryForm.data('url');
                //TODO
               //TODO

                var formData = {
                    category: category.val(),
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
                        btnUpdateCategory.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btnUpdateCategory.html("Update");
                        $.toast({
                            heading: 'Successfully updated service category',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnUpdateCategory.html("Update");
                        $.toast({
                            heading: 'Couldnt update service category',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })

            });

            btnDetails.on('click', (e) => {
                e.preventDefault();
                //TODO
                var name = $('#name').val();;

                var postURL = detailsForm.data('url');
                //TODO

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: {
                        name: name
                    },
                    beforeSend: function() {
                        btnDetails.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btnDetails.html(saveText);
                        $.toast({
                            heading: 'Successfully updated service details',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnDetails.html(saveText);
                        $.toast({
                            heading: 'Couldnt update service details',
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