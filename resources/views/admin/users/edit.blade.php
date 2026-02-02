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
                                <h4>User</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.users.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Edit User</h4>

                        </div>
                    </div>
                    <form class="form users_form" id="users_form" method="POST" action="{{ route('admin.users.update',$user->id) }}" role="form">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input class="form-control email" value="{{ $user->email }}" type="email" id="email" name="email">
                            <div class="text text-warning email-error " id="email-error"></div>
                            @if ($errors->has('email'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('email') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label>Cellphone</label>
                            <input class="form-control" value="{{ $user->cellphone }}" type="tel" name="cellphone" id="cellphone">
                            <div class="text text-warning cellphone-error " id="cellphone-error"></div>
                            @if ($errors->has('cellphone'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('cellphone') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label>First Name</label>
                            <input class="form-control" value="{{ $user->profile->firstname }}" type="text" name="firstname" id="firstname" placeholder="Johnny Brown">
                            <div class="text text-warning firstname-error " id="firstname-error"></div>
                            @if ($errors->has('firstname'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('firstname') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label>Last name</label>
                            <input class="form-control" value="{{ $user->profile->lastname }}" type="text" name="lastname" id="lastname" placeholder="Johnny Brown">
                            <div class="text text-warning lastname-error " id="lastname-error"></div>
                            @if ($errors->has('lastname'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('lastname') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label>Nationality</label>
                            <input class="form-control" value="{{ $user->profile->nationality }}" type="text" name="nationality" id="nationality" placeholder="Johnny Brown">
                            <div class="text text-warning nationality-error " id="nationality-error"></div>
                            @if ($errors->has('nationality'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('nationality') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="example-datetime-local-input">Date of Birth</label>
                            <input class="form-control datetimepicker" value="{{ $user->profile->date_of_birth }}" name="date_of_birth" id="date_of_birth" placeholder="Choose Date anf time" type="text">
                            <div class="text text-warning date-of-birth-error " id="date-of-birth-error"></div>
                            @if ($errors->has('date_of_birth'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('date_of_birth') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="role">Gender</label>
                                    <select class='custom-select form-control' name="gender" id="gender" required>
                                        <option value=""> Select a gender</option>
                                        <option value="0" {{ $user->profile->gender == 0 ? 'selected' : '' }}><i class="fa fa-male" aria-hidden="true"></i> Male</option>
                                        <option value="1" {{ $user->profile->gender == 1 ? 'selected' : '' }}><i class="fa fa-female" aria-hidden="true"></i> Female</option>
                                    </select>
                                    @if ($errors->has('gender'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('gender') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="role">Assign Role</label>
                                    <select class='custom-select2 form-control' multiple="multiple" style="width:100%" name="roles[]" id="role" required>
                                        <option value="">Select one</option>
                                        @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ in_array($role->id,$assignedRolesId) ? 'selected' : "" }}> {{$role->name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('role'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('role') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <input type="checkbox" id="status" name="status" checked class="switch-btn" id="switch-btn" data-color="#0099ff">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-outline-primary" id="btnsubmit_user">Save</button>
                            <button type="reset" class="btn btn-outline-secondary" id="reset">Cancel</button>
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
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}"></script>
    <script>
        $(document).ready(function() {
            $('.users_form').validate({
                ignore: [],
                rules: {
                    email: {
                        required: true,
                        email: true,
                    },
                    firstname: {
                        required: true,
                        minlength: 2,
                        maxlength: 15,
                    },
                    lastname: {
                        required: true,
                        minlength: 2,
                        maxlength: 15,

                    },
                    cellphone: {
                        required: true,
                        minlength: 8,


                    },
                    nationality: {
                        minlength: 4,
                        maxlength: 80,
                    },

                },
                messages: {
                    firstname: {
                        required: "Please provide a Firstname",

                    },
                    lastname: {
                        required: "Please provide a lastname",

                    },
                    cellphone: {
                        required: "Please provide a phone number",

                    },

                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: function(form) {

                    form.submit(); // submit the form
                }

            });
        });
    </script>
</body>

</html>