<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!--csrf token-->
    <meta name="csrf-token" content="{{ csrf_token() }}" />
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
                            <div class="title">
                                <h4>Business</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('agents.index') }}">Businesses</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('agents.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Edit Account</h4>

                            </div>
                        </div>
                        <form class="users_form" id="users_form" data-url="{{ route('agents.updateAccount', isset($business->user->profile->id) ? $business->user->profile->id : '') }}">
                            @csrf

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input class="form-control email" value="{{ (isset($business->user->email))  ? $business->user->email : ""  }}" type="email" id="email" name="email">
                                <div class="text text-warning email-error " id="email-error"></div>
                                @if ($errors->has('email'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('email') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Cellphone</label>
                                <input class="form-control cellphone" value="{{ (isset($business->user->cellphone))  ? $business->user->cellphone : ""  }}" type="tel" name="cellphone" id="cellphone">
                                <div class="text text-warning cellphone-error " id="cellphone-error"></div>
                                @if ($errors->has('cellphone'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('cellphone') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>First Name</label>
                                <input class="form-control firstname" value="{{ (isset($business->user->profile->firstname))  ? $business->user->profile->firstname : ""  }}" type="text" name="firstname" id="firstname" placeholder="Johnny Brown">
                                <div class="text text-warning firstname-error " id="firstname-error"></div>
                                @if ($errors->has('firstname'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('firstname') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Last name</label>
                                <input class="form-control lastname" value="{{ (isset($business->user->profile->lastname))  ? $business->user->profile->lastname : ""  }}" type="text" name="lastname" id="lastname" placeholder="Johnny Brown">
                                <div class="text text-warning lastname-error " id="lastname-error"></div>
                                @if ($errors->has('lastname'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('lastname') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btnAccount">Save</button>

                            </div>
                        </form>
                    </div>
                </section>

                <section class="section">
                    <!-- edit basic -->
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Edit Business</h4>
                            </div>
                        </div>
                        <form class="business_form" id="business_form" data-url="{{ route('agents.updateInfo',isset($business->id) ? $business->id : '') }}">
                            @csrf
                            <div class="form-group">
                                <label for="name">Business/Company Name</label>
                                <input class="form-control name" value="{{  isset($business->name) ? $business->name : '' }}" type="name" id="name" name="name">
                                <div class="text text-warning name-error " id="name-error"></div>
                                @if ($errors->has('name'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('name') }}</span>
                                </span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>Description (optional)</label>
                                {{-- <textarea class="_editor form-control description valid" name="description" id="description" aria-invalid="false" value="{{ $business->description }}">--}}
                                <textarea class="_editor form-control" type="des" name="description" id="description">{{ isset($business->description) ? $business->description : '' }}</textarea>
                                <div class="text text-warning description-error " id="description-error"></div>
                                @if ($errors->has('description'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('description') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btnEditBasicInformation">Save</button>
                            </div>
                        </form>
                    </div>
                </section>
                <section class="section">
                    <!-- Start edit category -->
                    <div class="pd-20 card-box mb-30">
                        <div class="row">
                            <div class="col-sm-12 form-group">
                                <h4>Services Offering</h4>
                            </div>
                        </div>
                        <form class="categoryForm" id="categoryForm" data-url="{{ route('agents.updateCategory',isset($business->uuid) ? $business->uuid : '') }}">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="label" for="category">
                                            Business Category/Industry <small class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Click box to search</small>
                                        </label>
                                        <select class="custom-select2 form-control category" id="category" multiple="multiple" name="category[]" style="width:100% !important;">
                                            <option value="">Select Industry/Service</option>
                                            @foreach($categories as $category)
                                            @foreach($businessCategories as $businessCategory)
                                            <option value="{{ $category->id }}" @if($category->id == $businessCategory->category_id)) selected @endif >{{ $category->name }}</option>
                                            @endforeach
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
                        </form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-outline-primary btnSubmitCategory">Save</button>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Edit Category -->
                </section>

                <!--edit ContactInfo-->
                <section class="section">
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Edit Business Contact Information</h4>
                            </div>
                        </div>
                        <form class="business_form1" id="business_form1" data-url="{{ route('agents.updateContactInformation', isset($business->contacts->id) ? $business->contacts->id : '') }}">
                            @csrf
                            <div class="form-group">
                                <label for="primary_cellphone">Business Cellphone</label>
                                <input class="form-control primary_cellphone" value="{{ (isset($contactInformation->primary_cellphone))  ? $contactInformation->primary_cellphone : ""  }}" type="primary_cellphone" id="primary_cellphone" name="primary_cellphone">
                                <div class="text text-warning primary_cellphone-error " id="primary_cellphone-error"></div>
                                @if ($errors->has('primary_cellphone'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('primary_cellphone') }}</span>
                                </span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="primary_email">Business Email</label>
                                <input class="form-control primary_email" value="{{ (isset($contactInformation->primary_email))  ? $contactInformation->primary_email : ""  }}" type="des" name="primary_email" id="primary_email">
                                <div class="text text-warning primary_email-error " id="primary_email-error"></div>
                                @if ($errors->has('primary_email'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('primary_email') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label for="primary_landline">Landline</label>
                                <input class="form-control primary_landline" value="{{ (isset($contactInformation->primary_landline))  ? $contactInformation->primary_landline : ""   }}" type="primary_landline" id="primary_landline" name="primary_landline">
                                <div class="text text-warning primary_cellphone-error " id="primary_landline-error"></div>
                                @if ($errors->has('primary_landline'))
                                <span class="help-block">
                                    <span class="text text-danger">{{ $errors->first('primary_landline') }}</span>
                                </span>
                                @endif
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-outline-primary btnSubmitContactInformation">Save</button>

                            </div>
                        </form>
                    </div>
                </section>

                <section class="section">
                    <div class="pd-20 card-box mb-30">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Edit Branch</h4>
                            </div>
                        </div>
                        <form class="branch_form" id="branch_form" data-url="{{ route('agents.updateBranch',(isset($branch->id))  ? $branch->id : "") }}">
                            @csrf

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="label" for="location">
                                            Location
                                        </label>
                                        <select class="custom-select2 form-control form-control location" id="location" name="location" style="width:100% !important;">
                                            <option value="">Select One</option>
                                            @foreach($locations as $location)
                                            <option value="{{ $location->id }}" @if($location->id == (isset($branch->location_id)) ? $branch->location_id : "")) selected @endif name="location_id" id="location_id" >{{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="street_name">
                                            Street Name
                                        </label>
                                        <input type="text" value="{{  (isset($branch->street_name))  ? $branch->street_name : ""   }}" value="" name="street_name" id="street_name" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="plot_number">
                                            Plot Number
                                        </label>
                                        <input type="text" value="{{  (isset($branch->plot_number))  ? $branch->plot_number : ""}}" name="plot_number" id="plot_number" class="form-control">

                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="building_name">
                                            Building Name
                                        </label>
                                        <input type="text" value="{{  (isset($branch->building_name))  ? $branch->building_name : "" }}" name="building_name" id="building_name" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="office_number">
                                            Office Number
                                        </label>
                                        <input type="number" value="{{  (isset($branch->office_number))  ? $branch->office_number : "" }}" name="office_number" id="office_number" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-outline-primary btnShowAddBranches">Save</button>

                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
    @include('layouts.partials.footer')
    @include('layouts.partials.scripts')
    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>

    <script>
        $(function() {
            'use strict';
            //html
            var savingHtml = 'Saving..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var saveText = 'Save';

            //btns
            var btnEditBasicInformation = $('.btnEditBasicInformation');
            var btnShowAddBranches = $('.btnShowAddBranches');
            var btnSubmitContactInformation = $('.btnSubmitContactInformation');
            var btnAccount = $('.btnAccount');
            var btnSubmitCategory = $('.btnSubmitCategory');

            //forms
            var branchesForm = $('#branch_form');
            var basicInformationForm = $('#business_form');
            var contactInformationForm = $('#business_form1');
            var accountInformation = $('#users_form');
            var categoryForm = $('#categoryForm');

            //basic information submit handling



            //Basic info
            btnEditBasicInformation.on('click', (e) => {
                e.preventDefault();
                var name = $('.name');
                var description = $('#description');

                var postURL = basicInformationForm.data('url');

                var formData = {
                    name: name.val(),
                    description: description.val(),

                };
                //caling the function

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    data: formData,
                    type: 'POST',
                    datatype: 'json',
                    success: function(response) {
                        $.toast({
                            heading: 'Sucess',
                            text: 'Business updated.',
                            icon: 'Sucess',
                            position: 'top-right'
                        });
                    },
                    error: function(err) {
                        $.toast({
                            heading: 'Warning',
                            text: 'Name exists, please try another name.',
                            icon: 'Error',
                            position: 'top-right'
                        });
                    }
                });

            });

            //contact information
            btnSubmitContactInformation.on('click', (e) => {
                e.preventDefault();
                var cellphone = $('.primary_cellphone');
                var email = $('.primary_email');
                var landline = $('.primary_landline');

                var postURL = contactInformationForm.data('url');

                var formData = {
                    primary_cellphone: cellphone.val(),
                    primary_email: email.val(),
                    primary_landline: landline.val(),
                };

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnSubmitContactInformation.html(savingHtml);
                    },
                    success: (response) => {
                        btnSubmitContactInformation.html(saveText);
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnSubmitContactInformation.html(saveText);
                        $.toast({
                            heading: 'Error',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })
            });

            //Account Information
            btnAccount.on('click', (e) => {
                e.preventDefault();
                var cellphone = $('.cellphone');
                var email = $('.email');
                var firstname = $('.firstname');
                var lastname = $('.lastname');


                var postURL = accountInformation.data('url');

                var formData = {
                    cellphone: cellphone.val(),
                    email: email.val(),
                    firstname: firstname.val(),
                    lastname: lastname.val(),

                };

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnAccount.html(savingHtml);
                    },
                    success: (response) => {
                        btnAccount.html(saveText);
                        $.toast({
                            heading: 'Success',
                            text: 'UserProfile updated',
                            icon: 'success',
                            position: 'top-right'
                        });
                    },
                    error: (err) => {
                        btnAccount.html(saveText);
                        $.toast({
                            heading: 'Error',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })
            });

            //Business branch
            btnShowAddBranches.on('click', (e) => {
                e.preventDefault();
                var location = $('#location_id');
                var street_name = $('#street_name');
                var plot_number = $('#plot_number');
                var building_name = $('#building_name');
                var office_number = $('#office_number');


                var postURL = branchesForm.data('url');

                var formData = {
                    location: location.val(),
                    street_name: street_name.val(),
                    plot_number: plot_number.val(),
                    building_name: building_name.val(),
                    office_number: office_number.val(),
                };

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnShowAddBranches.html(savingHtml);
                    },
                    success: (response) => {
                        btnShowAddBranches.html(saveText);
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });
                    },
                    error: (err) => {
                        btnShowAddBranches.html(saveText);
                        $.toast({
                            heading: 'Error',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })
            });

            //Business category
            btnSubmitCategory.on('click', (e) => {
                e.preventDefault();

                var category = $('#category');


                var postURL = categoryForm.data('url');

                var formData = {
                    category: category.val(),
                };

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnSubmitCategory.html(savingHtml);
                    },
                    success: (response) => {
                        btnSubmitCategory.html(saveText);
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });
                    },
                    error: (err) => {
                        btnSubmitCategory.html(saveText);
                        $.toast({
                            heading: 'Error',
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