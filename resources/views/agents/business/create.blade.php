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
                                <h4>Business</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Busisness</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="#" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <form class="_form" id="form" action="{{ route('agents.storeBusiness') }}" method="post" role="form">
                    @csrf
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="clearfix">
                                <div class="pull-left">
                                    <h4 class="text-blue h4">Create New Business</h4>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="row">
                                <div class="col-sm-12 form-group">
                                    <h4>Account Details</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12" style="border:1px dashed gray; text-align: center; padding: 0px; display: none; height: fit-content;" id="accountDiv">
                                    <table class="table table-striped m-table" style="text-align: left;">
                                        <tbody id="accountTableBody">
                                            <tr>
                                                <th colspan="2" style="text-align: center;">Account Details</th>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-primary select-account" id="select-account" style="text-align: center; color: #FFF; margin-bottom: 10px;">Select</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input class="form-control validationGroup1 email" type="email" id="email" name="email">
                                        <div class="text text-warning email-error " id="email-error"></div>
                                        @if ($errors->has('email'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('email') }}</span>
                                        </span>
                                        @endif

                                    </div>

                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Cell Phone</label>
                                        <input class="form-control validationGroup1 cellphone" type="tel" name="cellphone" id="cellphone">
                                        <div class="text text-warning cellphone-error " id="cellphone-error"></div>
                                        @if ($errors->has('cellphone'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('cellphone') }}</span>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input class="form-control firstname" type="text" name="firstname" id="firstname" placeholder="John">
                                        <div class="text text-warning firstname-error " id="firstname-error"></div>
                                        @if ($errors->has('firstname'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('firstname') }}</span>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Last name</label>
                                        <input class="form-control lastname" type="text" name="lastname" id="lastname" placeholder="Doe">
                                        <div class="text text-warning lastname-error " id="lastname-error"></div>
                                        @if ($errors->has('lastname'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('lastname') }}</span>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="name">Business/Company Name</label>
                                        <input class="form-control name" type="text" id="name" name="name">
                                        <div class="text text-warning business-name-error " id="business-name-error"></div>
                                        @if ($errors->has('name'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('name') }}</span>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Description (optional)</label>
                                        <textarea class=" _editor form-control description" name="description" id="description" cols="3"></textarea>
                                        @if ($errors->has('description'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('description') }}</span>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="row">
                                <div class="col-sm-12 form-group">
                                    <h4>Services Offering</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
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
                    </section>
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="row">
                                <div class="col-sm-12 form-group">
                                    <h4>Location</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="label" for="location">
                                            City/Town
                                        </label>
                                        <select class="custom-select2 form-control form-control location" id="location" name="location" style="width:100% !important;">
                                            <option value="">Select One</option>
                                            @foreach($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('location'))
                                        <span class="help-block">
                                            <span class="text text-danger">{{ $errors->first('location') }}</span>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="street_name">
                                            Street Name/Ward Name (optional)
                                        </label>
                                        <input type="text" name="street_name" id="street_name" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="plot_number">
                                            Plot Number (optional)
                                        </label>
                                        <input type="text" name="plot_number" id="plot_number" class="form-control">

                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="building_name">
                                            Building Name (optional)
                                        </label>
                                        <input type="text" name="building_name" id="building_name" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="office_number">
                                            Office Number (optional)
                                        </label>
                                        <input type="text" name="office_number" id="office_number" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <br>
                        </div>
                    </section>
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="row">
                                <div class="col-sm-12 form-group">
                                    <h4>Business Contact Information</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="label" for="primary_cellphone">
                                            Business Cellphone (optional)
                                        </label>
                                        <input type="text" name="primary_cellphone" id="primary_cellphone" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="label" for="primary_email">
                                            Business Email (optional)
                                        </label>
                                        <input type="text" name="primary_email" id="primary_email" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="label" for="primary_landline">
                                            Landline (optional)
                                        </label>
                                        <input type="text" name="primary_landline" id="primary_landline" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="label" for="box_name">
                                            <span class="text text-dark"></span> Postal Box Name
                                        </label>
                                        <input type="text" name="box_name" id="box_name" class="form-control boxName">
                                        <div class="text text-warning box-name-error " id="box-name-error"></div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="label" for="website">
                                            <span class="text text-dark"> <i class="fa fa-internet-explorer" aria-hidden="true"></i> Website (optional)
                                        </label>
                                        <input type="text" name="website" id="website" class="form-control website">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="label" for="facebook_url">
                                            <span class="text text-info"><i class="fa fa-facebook-official" aria-hidden="true"></i></span> Facebook (optional)
                                        </label>
                                        <input type="text" name="facebook_url" id="facebook_url" class="form-control facebook_url">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="row">
                                <div class="col-sm-12 form-group">
                                    <h4>Operating Hours</h4>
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
                    </section>
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-outline-primary submit" id="submit">Save</button>
                                        <button type="reset" class="btn btn-outline-secondary" id="reset">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                </form>

                <!--end form-->
            </div>
            @include('layouts.partials.footer')
        </div>

    </div>


    @include('layouts.partials.scripts')

    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js') }}"></script>
    <script src="{{ asset('js/scripts/agent/validations/createBusiness.js') }}"></script>

    <script>
        $(document).ready(function() {

            var email = $('.email');
            var businessName = $('.name')
            var firstname = $('.firstname');
            var lastname = $('.lastname');
            var cellphone = $('.cellphone');

            var btnSubmitCreateBusiness = $('#submit');

            var accountData;
            var btnselectAccount = $('.select-account');
            $(email).on("change", function() {

                setTimeout(() => {
                    let emailValue = email.val();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        url: "{{ route('agents.checkExistingAccount ') }}",
                        data: {
                            "email": emailValue,
                        },
                        type: 'POST',
                        datatype: 'json',
                        success: function(response) {
                            let data = response.data;
                            if (data != null) {
                                accountData = data;
                                $('#accountTableBody').empty();
                                var append = '<tr>' +
                                    '<th>First Name</th>' +
                                    '<td>' + data.profile.firstname + '</td>' +
                                    '</tr>' +
                                    '<tr>' +
                                    '<th>Last Name</th>' +
                                    '<td>' + data.profile.lastname + '</td>' +
                                    '</tr>' +
                                    '<tr>' +
                                    '<th>Email</th>' +
                                    '<td>' + data.email + '</td>' +
                                    '</tr>' +
                                    '<tr>' +
                                    '<th>Cellphone</th>' +
                                    '<td>' + data.profile.cellphone + '</td>' +
                                    '</tr>';
                                $('#accountTableBody').append(append);
                                $('#accountDiv').css('display', 'block');


                            } else {
                                $('#accountDiv').css('display', 'none');
                            }
                        }
                    });


                }, 200);
            });

            $(businessName).on("change", function() {
                //var businessName = $('#name');
                setTimeout(() => {
                    let businessNameValue = businessName.val();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        url: "{{ route('business.checkBusinessNameExist ') }}",
                        data: {
                            "name": businessNameValue,
                        },
                        type: 'POST',
                        datatype: 'json',
                        success: function(response) {
                            if (response.data == true) {
                                $(businessName).addClass('form-control-warning');
                                $(businessName).removeClass('form-control-success');
                                $('.business-name-error').text(response.message);
                                $(btnSubmitCreateBusiness).prop('disabled', true);
                            } else {
                                $(businessName).removeClass('form-control-warning');
                                $(businessName).addClass('form-control-success');
                                $('.business-name-error').text('');
                                $(btnSubmitCreateBusiness).prop('disabled', false);
                            }
                        },
                        error: function(err) {
                            
                        }
                    });
                }, 200);
            });

            $(btnselectAccount).on('click', (e) => {
                e.preventDefault()
                email.val(accountData.email);
                firstname.val(accountData.profile.firstname);
                lastname.val(accountData.profile.lastname);
                cellphone.val(accountData.profile.cellphone);
                $('#accountDiv').css('display', 'none');
            });

        });
    </script>
</body>

</html>