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
                                    <li class="breadcrumb-item active" aria-current="page">User Information</li>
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
                            <h4 class="text-blue h4">View User Information</h4>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-sm-12 text-left">
                            @if ($user->status == 2)

                            <form style="float:left;" class="form usersverification_form" id="usersverification_form" method="POST" action="{{ route('admin.users.unsuspendAccount', $user->id)}}" role="form">
                                @csrf
                                <a href="modal" data-toggle="modal" data-target="#modalforsuspend" class="edit-avatar"><button type="submit" class="btn btn-secondary">Unsuspend Account</button></a>
                                <div class="modal fade" id="modalforsuspend" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Suspend</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <h4>Unsuspend user account?</h4>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-outline-primary" id="btnsubmit_suspension">
                                                    <i class="fa fa-upload" aria-hidden="true"></i> Unsuspend
                                                </button>
                                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Close</button>
                                                <p class="upload-error"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            @elseif ($user->status == 0)

                            <form style="float:left;" class="form usersverification_form" id="usersverification_form" method="POST" action="{{ route('admin.users.suspendAccount', $user->id)}}" role="form">
                                @csrf
                                <a href="modal" data-toggle="modal" data-target="#modalforsuspend" class="edit-avatar"><button type="submit" class="btn btn-success">Suspend Account</button></a>
                                <div class="modal fade" id="modalforsuspend" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Suspend</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <h4>Suspend user account?</h4>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-outline-primary" id="btnsubmit_suspension" onclick=" {{ route(admin.users.suspendAccount, $user->id) }} ">
                                                    <i class="fa fa-upload" aria-hidden="true"></i> Suspend
                                                </button>
                                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Close</button>
                                                <p class="upload-error"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            @endif

                            <div style="width:50%; margin:auto;">
                                <form style="float:right;" class="form usersverification_form" id="usersverification_form" method="POST" action="{{ route('admin.users.verifyAccount', $user->id) }}" role="form">
                                    @csrf
                                    <a href="modal" data-toggle="modal" data-target="#modal" class="edit-avatar"><button type="submit" class="btn btn-success">Verify Account</button></a>
                                    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-left" role="document">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Verify</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <h4>Are you Verifying Account?</h4>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-outline-primary" id="btnsubmit_suspension" data-url="{{ route('admin.users.verifyAccount', $user->id)}}">
                                                        <i class="fa fa-upload" aria-hidden="true"></i> Verify
                                                    </button>
                                                    <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Close</button>
                                                    <p class="upload-error"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <form class="form usersverification_form" id="usersverification_form" method="POST" action="{{-- {{ route('admin.users.verifyAccount', $user->id)}} --}}" role="form">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label style="font-size: 18px; font-weight:bold;">First Name</label>
                                    <input class="form-control-plaintext" value="{{ $user->profile->firstname }}" type="text" name="firstname" id="firstname" placeholder="Johnny Brown">
                                    <div class="text text-warning firstname-error " id="firstname-error"></div>
                                    @if ($errors->has('firstname'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('firstname') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label style="font-size: 18px; font-weight:bold;">Last Name</label>
                                    <input class="form-control-plaintext" value="{{ $user->profile->lastname }}" type="text" name="lastname" id="lastname" placeholder="Johnny Brown">
                                    <div class="text text-warning lastname-error " id="lastname-error"></div>
                                    @if ($errors->has('lastname'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('lastname') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for="email" style="font-size: 18px; font-weight:bold;">Email</label>
                                    <input class="form-control-plaintext email" value="{{ $user->email }}" type="email" id="email" name="email">
                                    <div class="text text-warning email-error " id="email-error"></div>
                                    @if ($errors->has('email'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('email') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>


                            <div class="col">
                                <div class="form-group">
                                    <label style="font-size: 18px; font-weight:bold;">Nationality</label>
                                    <input class="form-control-plaintext" value="{{ $user->profile->nationality }}" type="text" name="nationality" id="nationality">
                                    <div class="text text-warning nationality-error " id="nationality-error"></div>
                                    @if ($errors->has('nationality'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('nationality') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for="example-datetime-local-input" style="font-size: 18px; font-weight:bold;">Date of Birth</label>
                                    <input class="form-control-plaintext datetimepicker" value="{{ Carbon\Carbon::createFromDate($user->profile->year,$user->profile->month,$user->profile->day)->format('Y-m-d')}}" name="date_of_birth" id="date_of_birth" type="text">
                                    <div class="text text-warning date-of-birth-error " id="date-of-birth-error"></div>
                                    @if ($errors->has('date_of_birth'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('date_of_birth') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label style="font-size: 18px; font-weight:bold;">Cellphone</label>
                                    <input class="form-control-plaintext" value="{{ $user->profile->cellphone }}" type="tel" name="cellphone" id="cellphone">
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
                            <div class="col">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <input type="checkbox" id="status" name="status" checked class="switch-btn" id="switch-btn" data-color="#0099ff">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="gender" style="font-size: 18px; font-weight:bold;">Gender</label>
                                    <select class='form-control-plaintext' name="gender" id="gender" required>
                                        @if ($user->profile->gender == 0)
                                        <option value="0" {{ $user->profile->gender === 0 ? 'selected' : '' }}><i class="fa fa-male" aria-hidden="true"></i> Male</option>
                                        @else
                                        <option value="1" {{ $user->profile->gender === 1 ? 'selected' : '' }}><i class="fa fa-female" aria-hidden="true"></i> Female</option>
                                        @endif
                                    </select>
                                    @if ($errors->has('gender'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('gender') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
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
            $('.usersverification_form').validate({
                ignore: [],
                rules: {
                    email: {
                        email: true,
                    },
                    firstname: {
                        minlength: 2,
                        maxlength: 15,
                    },
                    lastname: {
                        minlength: 2,
                        maxlength: 15,
                    },
                    cellphone: {
                        minlength: 8,
                    },
                    nationality: {
                        minlength: 4,
                        maxlength: 80,
                    },

                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: function(form) {
                    //TODO

                    form.submit(); // submit the form
                    //TODO
                }

            });
        });
    </script>
</body>

</html>