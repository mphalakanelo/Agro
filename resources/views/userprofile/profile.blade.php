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
    <link rel="stylesheet" type="text/css" href="{{ asset('template/src/plugins/cropperjs/dist/cropper.css') }}">
    <!-- toast -->
    <link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-00K74NHT3S"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-00K74NHT3S');
    </script>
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
                                <h4>Profile</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('business.registeredBusinesses') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('business.registeredBusinesses') }}" role="button">
                                <i class="fa fa-home" aria-hidden="true"></i> Home
                            </a>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30">
                        <div class="pd-20 card-box height-100-p">
                            <div class="profile-photo">
                                <a href="modal" data-toggle="modal" data-target="#modal" class="edit-avatar text text-info shadow"> <i class="fa fa-folder-open" aria-hidden="true"></i> </a>
                                @if(isset($userprofile->profile_picture))
                                <span class="btn btn-outline-danger btn-sm btn-rounded btnRemoveAvatar" data-url="{{ route('user.clearProfilePicture') }}"><i class="icon-copy fa fa-trash-o" aria-hidden="true"></i></span>
                                @else
                                @endif
                                @if(isset($userprofile->profile_picture))
                                <img style="width: 100%;height:160px" src="{{ $userprofile->profile_picture ? Storage::disk('s3')->url($userprofile->profile_picture) : 'https://via.placeholder.com/150' }}" class="avatar-photo">
                                @endif
                                <div class="modal fade profilePictureModal" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                    <form enctype="multipart/form-data" id="modal_avatar_upload" method="POST">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-body pd-5">
                                                    @if(isset($userprofile->profile_picture))
                                                    <div class="img-container">
                                                        <img class="avatar-image" id="avatar-image" src="{{ Storage::disk('s3')->url($userprofile->profile_picture) }}" alt="Picture">
                                                    </div>
                                                    @else
                                                    <div class="img-container">
                                                        <img class="avatar-image" id="avatar-image" src="https://via.placeholder.com" alt="Picture">
                                                    </div>
                                                    @endif
                                                    <div class="img-input">
                                                        <input id="avatar-input" name="avatar-input" class="avatar-input" type="file" style="position: fixed; top: -100em">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-dark btnOpenFileDialog">
                                                        <i class="icon-copy fa fa-folder-open" aria-hidden="true"></i>
                                                        Select Image
                                                    </button>
                                                    <button type="submit" class="btn btn-outline-primary btnUploadAvatar" data-url="{{ route('user.updateProfilePicture') }}">
                                                        <i class="fa fa-upload" aria-hidden="true"></i> Upload
                                                    </button>

                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                    <p class="upload-error"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <h5 class="text-center h5 mb-0 mt-5">{{ isset(auth()->user()->profile->firstname) ? auth()->user()->profile->firstname : ''  }} {{ isset(auth()->user()->profile->lastname) ? auth()->user()->profile->lastname : ''}}</h5>
                            {{--<p class="text-center text-muted font-14">{{ auth()->user()->profile->lastname }}</p>--}}


                            <div class="profile-info">
                                <h5 class="mb-20 h5 text-blue">Contact Information</h5>
                                <ul>
                                    <li>
                                        <span>Email Address:</span>
                                        {{ auth()->user()->email }}
                                    </li>
                                    <li>
                                        <span>Phone Number:</span>
                                        {{ auth()->user()->cellphone }}
                                    </li>
                                    <li>
                                        <span>Nationality:</span>
                                        {{ auth()->user()->nationality }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
                        <div class="card-box height-100-p overflow-hidden">
                            <div class="profile-tab height-100-p">
                                <div class="tab height-100-p">
                                    <ul class="nav nav-tabs customtab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab" href="#profile_update" role="tab">Update Profile</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab" href="#security" role="tab">Security</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab" href="#preferences" role="tab">Preferences</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab" href="#delete_user" role="tab">Remove Account</a>
                                        </li>
                                        {{-- <li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#kyc_documents" role="tab">KYC Documentation</a>
										</li> --}}
                                    </ul>
                                    <div class="tab-content">
                                        <!-- Timeline Tab start -->
                                        <div class="tab-pane fade show active" id="profile_update" role="tabpanel">
                                            <div class="pd-20">
                                                <div class="profile-setting">

                                                    <form class="form" id="userprofileupdate_form" data-url="{{ route('userprofile.update', isset($userprofile->id) ? base64_encode($userprofile->id) : '') }}">
                                                        <ul>
                                                            <li class="weight-500 col-md-12">
                                                                <div class="form-group">
                                                                    <label>Email</label>
                                                                    <input class="form-control" type="email" name="email" id="email" value="{{ auth()->user()->email }}">
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Mobile Number</label>
                                                                    <input class="form-control cellphone" type="tel" name="cellphone" id="cellphone" value="{{ auth()->user()->cellphone }}">
                                                                    <div class="text text-warning cellphone-error " id="cellphone-error"></div>
                                                                </div>
                                                                <div class="form-group">

                                                                    <label>First Name</label>
                                                                    @if(isset($userprofile->firstname))
                                                                    <input class="form-control" type="text" name="firstname" id="firstname" placeholder="John" value="{{ auth()->user()->profile->firstname }}">
                                                                    @else
                                                                    <input class="form-control" type="text" name="firstname" id="firstname" placeholder="John">
                                                                    @endif
                                                                </div>
                                                                <div class="form-group">

                                                                    <label>Last name</label>
                                                                    @if(isset($userprofile->lastname))
                                                                    <input class="form-control" type="text" name="lastname" id="lastname" placeholder="Doe" value="{{ auth()->user()->profile->lastname }}">
                                                                    @else
                                                                    <input class="form-control" type="text" name="lastname" id="lastname" placeholder="Doe">
                                                                    @endif
                                                                </div>
                                                                <div class="form-group">

                                                                    <label>Nationality</label>
                                                                    @if(isset($userprofile->nationality))
                                                                    <input class="form-control" type="text" name="nationality" id="nationality" placeholder="Motswana" value="{{  auth()->user()->profile->nationality }}">
                                                                    @else
                                                                    <input class="form-control" type="text" name="nationality" id="nationality" placeholder="Motswana">
                                                                    @endif
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="example-date-local-input">Date of Birth</label>
                                                                    @if(isset($userprofile->date_of_birth))
                                                                    <input class="form-control date-picker" name="date_of_birth" id="date_of_birth" placeholder="Date" type="text" value="{{  auth()->user()->profile->date_of_birth }}">
                                                                    @else
                                                                    <input class="form-control date-picker" type="text" name="date_of_birth" id="date_of_birth" placeholder="Date">
                                                                    @endif
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="role">Gender</label>
                                                                    <select class='col-md-4 form-control' name="gender" id="gender">
                                                                        <option value="">Select Gender</option>
                                                                        @if(isset($userprofile->gender))
                                                                        <option value="0" {{ $userprofile->gender == '0' ? 'selected' : '' }}> Male </option>
                                                                        <option value="1" {{ $userprofile->gender == '1' ? 'selected' : '' }}> Female </option>
                                                                        @else
                                                                        <option value="0"> Male </option>
                                                                        <option value="1"> Female </option>
                                                                        @endif
                                                                    </select>
                                                                </div>
                                                                <br>
                                                                <br>
                                                                <div class="form-group">
                                                                    {{-- <button type="reset" class="btn btn-secondary">Cancel</button> --}}
                                                                    <button type="submit" class="btn btn-outline-primary" id="btnsubmit">Save</button>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Timeline Tab End -->
                                        <!-- Setting Tab start -->
                                        <div class="tab-pane fade height-100-p" id="security" role="tabpanel">
                                            <div class="pd-20">
                                                <div class="profile-setting">
                                                    <form class="form" id="security-form" data-url="{{ route('user.storePassword')}}">
                                                        <ul>
                                                            <li class="weight-500 col-md-12">
                                                                <h4 class="text-blue h5 mb-20">Edit your Password</h4>
                                                                <div class="form-group">
                                                                    <label>Current Passwrod</label>
                                                                    <input class="form-control form-control-lg" type="password" name="current_password" id="current_password" required=''>
                                                                    <div class="text text-warning current-password-error " id="current-password-error"></div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>New Password</label>
                                                                    <input class="form-control form-control-lg" type="password" name="password" id="password" placeholder="New Password">
                                                                    <div class="text text-warning password-error " id="password-error"></div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Confirm Password</label>
                                                                    <input class="form-control form-control-lg" type="password" name="password_confirmation" id="password_confirmation" placeholder="Re-Enter Password">
                                                                    <div class="text text-warning password-confirmation-error " id="password-confirmation-error"></div>
                                                                </div>
                                                                <div class="form-group mb-0">
                                                                    <button type="submit" class="btn btn-outline-primary" id="btnsubmit_password">Save</button>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Timeline Tab End -->
                                        <!-- Setting Tab start -->
                                        {{-- <div class="tab-pane fade height-100-p" id="kyc_documents" role="tabpanel">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="pd-20">
                                                                <img class="img-fluid img-thumbnail" src="{{ isset(auth()->user()->kycdocuments->omang) ? Storage::disk('s3')->url(auth()->user()->kycdocuments->omang) : 'https://via.placeholder.com/150' }}" alt="" srcset="">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="pd-20">
                                        <form class="form-upload-omang" id="form-upload-omang" data-url="{{ route('kyc.uploadOmang')  }}">
                                            <div class="form-group">
                                                <label class="form-label" for="omang-file">Upload certified copy of omang</label>
                                                <input type="file" class="form-control" id="omang-file" />
                                                <small class="omang-file-error" id="omang-file-error"></small>
                                            </div>
                                            <div class="form-group">
                                                <button type="button" class="btn btn-outline-primary btnUploadKycOmang" id="btnUploadKycOamng">
                                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="pd-20">
                                        <img class="img-fluid img-thumbnail" src="{{ isset(auth()->user()->kycdocuments->passport) ? Storage::disk('s3')->url(auth()->user()->kycdocuments->passport) : 'https://via.placeholder.com/150' }}" alt="" srcset="">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="pd-20">
                                        <form class="form-upload-passport" id="form-upload-passport" data-url="{{ route('kyc.uploadPassport')  }}">
                                            <div class="form-group">
                                                <label class="form-label" for="omang-file">Upload certified copy of passport</label>
                                                <input type="file" class="form-control" id="passport-file" />
                                                <small class="passport-file-error" id="passport-file-error"></small>
                                            </div>
                                            <div class="form-group">
                                                <button type="button" class="btn btn-outline-primary btnUploadKycPassport" id="btnUploadKycOamng">
                                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div> --}}
                <!-- Setting Tab End -->
                <!-- Timeline Tab start -->
                <div class="tab-pane fade height-100-p" id="preferences" role="tabpanel">
                    <div class="pd-20">
                        <div class="prefenrences-setting">
                            @if (isset(auth()->user()->email))
                            <form class="form" id="preferences_form" data-url="{{ route('subscriptions.updatePreference', auth()->user()->email)}}">
                                @csrf
                                <ul>
                                    <li class="weight-500 col-md-12">
                                        <div class="form-group">
                                            <label for="status">Mailing List</label>
                                            <input type="checkbox" name="status" checked class="switch-btn" id="status" data-color="#0099ff">
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" id="btn_mail_subscription" class="btn btn-primary">Save</button>
                                        </div>
                                    </li>
                                </ul>
                            </form>
                            @else

                            @endif


                        </div>
                    </div>
                </div>
                <!-- Timeline Tab End -->
                <!-- Setting Tab start -->
                <div class="tab-pane fade height-100-p" id="delete_user" role="tabpanel">
                    <div class="pd-20">
                        <div class="profile-setting">
                            <form class="form" id="delete-account-form" method="POST" action="{{ route('user.deleteAccount')}}">
                                @csrf
                                <ul>
                                    <li class="weight-500 col-md-12">
                                        <label>This will permenatly delete your account along with any businesses or business information you may have saved on this platform</label>
                                        <div class="form-group left">
                                            <a href="modal" data-toggle="modal" data-target="#modal1" class="btn-fluid"><i class="btn btn-danger">Delete My Account</i></a>
                                            <div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Delete</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>This action is irreversible and will remove all information about you and your business, to be a member of Botswana Services you will have to create a new account.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-outline-danger">
                                                                Delete
                                                            </button>
                                                            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Close</button>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Setting Tab End -->
            </div>
        </div>
    </div>
    @include('layouts.partials.footer')
    @include('layouts.partials.scripts')

    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script src="{{  asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
    <script src="{{  asset('js/scripts/avatarUpload.js') }}" defer></script>
    <script src="{{  asset('template/src/plugins/cropperjs/dist/cropper.js') }}" defer></script>
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>

    <script>
        function checkCellphone(cellphone) {
            var data = {
                cellphone: cellphone
            };
            var btnsubmit = $("#btnsubmit");
            $.get('{{ route('
                    user.checkIfCellphoneExits ') }}', data, 'JSON')
                .then((response, textStatus, jqXHR) => {

                    if (response.data == true) {
                        $('.cellphone').addClass('form-control-warning');
                        $('.cellphone').removeClass('form-control-success');
                        $('.cellphone-error').text(response.message);
                        $(btnsubmit).prop('disabled', true);
                    } else {
                        $('.cellphone').removeClass('form-control-warning');
                        $('.cellphone').addClass('form-control-success');
                        $('.cellphone-error').text('');
                        $(btnsubmit).prop('disabled', false);
                    }
                })
                .fail((err) => {
                    //TODO
                });
        }
    </script>
    <script>
        $(document).ready(function() {

            $('#cellphone').on("change", function() {
                setTimeout(() => {
                    var cellphoneVal = $('#cellphone').val();
                    checkCellphone(cellphoneVal);
                }, 200);
            });

            $("#userprofileupdate_form").validate({
                ignore: [],
                rules: {
                    email: {
                        required: true,
                        email: true,
                    },
                    firstname: {
                        /*  required: true, */
                        minlength: 2,
                        maxlength: 25,
                    },
                    lastname: {
                        /*   required: true, */
                        minlength: 2,
                        maxlength: 35,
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
                        required: "Please provide your firstname",

                    },
                    lastname: {
                        required: "Please provide your lastname",

                    },
                    cellphone: {
                        required: "Please provide mobile phone number ",

                    },

                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: function(form) {
                    //form.submit(); // submit the form
                    var email = $("#email").val();
                    var cellphone = $("#cellphone").val();
                    var firstname = $("#firstname").val();
                    var lastname = $("#lastname").val();
                    var nationality = $("#nationality").val();
                    var date_of_birth = $("#date_of_birth ").val();
                    var gender = $("#gender").val();
                    var btnsubmit = $("#btnsubmit");

                    const URL = $("#userprofileupdate_form").data("url");
                    //TODO
                    $.ajax({
                        type: "POST",
                        url: URL,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token()}}'
                        },
                        data: {
                            email: email,
                            cellphone: cellphone,
                            firstname: firstname,
                            lastname: lastname,
                            nationality: nationality,
                            date_of_birth: date_of_birth,
                            gender: gender,
                        },
                        dataType: "JSON",
                        beforeSend: function() {
                            $(btnsubmit).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },

                        success: function(response) {
                            $(btnsubmit).text('Save');
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-right',
                                icon: 'success'
                            });
                        },
                        error: function(err) {
                            $(btnsubmit).text('Save');
                            $.toast({
                                heading: 'Error',
                                text: response.message,
                                position: 'top-right',
                                icon: 'error',
                            });
                            //TODO
                        }
                    });
                },
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $("#security-form").validate({
                ignore: [],
                rules: {
                    current_password: {
                        required: true,
                        minlength: 6,
                        maxlength: 15,
                    },
                    password: {
                        required: true,
                        minlength: 6,
                        maxlength: 15,
                    },
                    password_confirmation: {
                        required: true,
                        minlength: 6,
                        maxlength: 15,
                        equalTo: "#password",
                    },
                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: function(form) {
                    //form.submit(); // submit the form
                    var current_password = $("#current_password").val();
                    var password = $("#password").val();
                    var password_confirmation = $("#password_confirmation").val();
                    var btnsubmit_password = $("#btnsubmit_password");

                    const URL = $("#security-form").data("url");

                    $.ajax({
                        type: "POST",
                        url: URL,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token()}}'
                        },
                        data: {
                            current_password: current_password,
                            password: password,
                            password_confirmation: password_confirmation,
                        },
                        dataType: "JSON",
                        beforeSend: function() {
                            $(btnsubmit_password).html('Saving.. <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },
                        success: function(response) {
                            $(btnsubmit_password).text('Save & Update');
                            if (response.errorBag) {
                                //check if each field has any error

                                if (response.errorBag.current_password) {
                                    $('.current-password-error').text(response.errorBag.current_password);
                                    $(current_password).addClass('form-control-warning')
                                }
                                if (response.errorBag.password) {
                                    $('.password-error').text(response.errorBag.password);
                                    $(password).addClass('form-control-warning');
                                }
                                if (response.errorBag.password_confirmation) {
                                    $('.password-error').text(response.errorBag.password_confirmation);
                                    $(password_confirmation).addClass('form-control-warning');
                                }
                            } else {

                                $(current_password).removeClass('form-control-warning');
                                $('.current-password-error').text('');


                                $.toast({
                                    heading: 'Success',
                                    text: 'User Password has been Updated.',
                                    icon: 'success',
                                    position: 'top-right',
                                });
                            }
                        },
                        error: function(err) {
                            $(btnsubmit_password).text('Save & Update');
                            $.toast({
                                heading: 'Error',
                                text: err.message,
                                icon: 'Error',
                                position: 'top-right',
                            });
                            //TODO

                        }
                    });

                },


            });
        });
    </script>
    <script>
        $(document).ready(function() {

            var switchElement = document.querySelector('.switch-btn');
            var init = new Switchery(switchElement);
        });
    </script>
    <script>
        $(document).ready(function() {

            $("#preferences_form").validate({
                ignore: [],
                rules: {
                    email: {
                        required: true,
                        email: true,
                    },
                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: function(form) {
                    //form.submit(); // submit the form
                    var status;
                    if ($('#status').is(":checked")) {
                        status = 1;
                    } else {
                        status = 0;
                    }

                    var btnsubmit = $("#btn_mail_subscription");

                    const URL = $("#preferences_form").data("url");

                    $.ajax({
                        type: "POST",
                        url: URL,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token()}}'
                        },
                        data: {
                            status: status,
                        },
                        dataType: "JSON",

                        beforeSend: function() {
                            $(btnsubmit).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },

                        success: function(response) {
                            $(btnsubmit).text('Save');
                            $.toast({
                                heading: 'Success',
                                text: 'Subcription details have been Updated.',
                                showHideTransition: 'slide',
                                position: 'top-right',
                                icon: 'success'
                            });

                        },
                        error: function(err) {
                            $(btnsubmit).text('Save');
                            $.toast({
                                heading: 'Error',
                                text: err.message,
                                howHideTransition: 'slide',
                                position: 'top-right',
                                icon: 'error'
                            });

                        }
                    });

                },
            });
        });
    </script>

    {{--
    <script>
           $('.btnUploadKycOmang').on('click',(e) => {
                const formData =  new FormData();
                const fileField = document.getElementById("omang-file");

                if(fileField.files.length == 0){
                    //TODO
                    $(fileField).addClass('form-control-warning');
                    $('.omang-file-error').text('please select file to upload.!');
                }else{

                    var filePath = fileField.value;
                    var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
                    if(!allowedExtensions.exec(filePath)){
                        $(fileField).addClass('form-control-warning');
                        $('.omang-file-error').text('Please upload file having extensions .jpeg/.jpg/.png only.');
                        $('.omang-file-error').addClass('text text-warning');
                    }else{
                        const fileSize = fileField.files[0].size / 1024 / 1024; // in MiB
                        if (fileSize > 2) {
                            $('.omang-file-error').text('file size must be less than 2mb');
                            // $(file).val(''); //for clearing with Jquery
                        } else {
                            // Proceed further
                            $(fileField).removeClass('form-control-warning');
                            $('.omang-file-error').text('');

                            $('.btnUploadKycOmang').html('uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                            //TODO
                            formData.append('omang',fileField.files[0]);
                            const omangformUpload = document.querySelector('#form-upload-omang');
                            let uploadURL = omangformUpload.dataset.url
                            //TODO


                            fetch(uploadURL ,{
                                method: 'POST' ,
                                body:formData,
                                headers:{'X-CSRF-Token': $('meta[name="_token"]').attr('content')},
                            }) .then(response => response.json())
                            .then(result =>{
                                //TODO
                                $('.btnUploadKycOmang').html(' <i class="fa fa-upload" aria-hidden="true"></i>');
                            })
                            .catch(error => {
                                //TODO
                                $('.btnUploadKycOmang').html(' <i class="fa fa-upload" aria-hidden="true"></i>');
                            });
                        }
                    }
                }
            });

            $('.btnUploadKycOmang').on('click',(e) => {
                const formData =  new FormData();
                const fileField = document.getElementById("omang-file");

                if(fileField.files.length == 0){
                    //TODO
                    $(fileField).addClass('form-control-warning');
                    $('.omang-file-error').text('please select file to upload.!');
                }else{

                    var filePath = fileField.value;
                    var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
                    if(!allowedExtensions.exec(filePath)){
                        $(fileField).addClass('form-control-warning');
                        $('.omang-file-error').text('Please upload file having extensions .jpeg/.jpg/.png only.');
                        $('.omang-file-error').addClass('text text-warning');
                    }else{
                        const fileSize = fileField.files[0].size / 1024 / 1024; // in MiB
                        if (fileSize > 2) {
                            $('.omang-file-error').text('file size must be less than 2mb');
                            // $(file).val(''); //for clearing with Jquery
                        } else {
                            // Proceed further
                            $(fileField).removeClass('form-control-warning');
                            $('.omang-file-error').text('');

                            $('.btnUploadKycOmang').html('uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                           //TODO
                            formData.append('omang',fileField.files[0]);
                            const omangformUpload = document.querySelector('#form-upload-omang');
                            let uploadURL = omangformUpload.dataset.url
                            //TODO


                            fetch(uploadURL ,{
                                method: 'POST' ,
                                body:formData,
                                headers:{'X-CSRF-Token': $('meta[name="_token"]').attr('content')},
                            }) .then(response => response.json())
                            .then(result =>{
                                //TODO
                                $('.btnUploadKycOmang').html(' <i class="fa fa-upload" aria-hidden="true"></i>');
                            })
                            .catch(error => {
                                //TODO
                                $('.btnUploadKycOmang').html(' <i class="fa fa-upload" aria-hidden="true"></i>');
                            });
                        }
                    }
                }
             });
    </script>
    <script>
        $('.btnUploadKycPassport').on('click',(e) => {
                const formData =  new FormData();
                const fileField = document.getElementById("passport-file");

                if(fileField.files.length == 0){
                    //TODO
                    $(fileField).addClass('form-control-warning');
                    $('.passport-file-error').text('please select file to upload.!');
                }else{

                    var filePath = fileField.value;
                    var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
                    if(!allowedExtensions.exec(filePath)){
                        $(fileField).addClass('form-control-warning');
                        $('.passport-file-error').text('Please upload file having extensions .jpeg/.jpg/.png only.');
                        $('.passport-file-error').addClass('text text-warning');
                    }else{
                        const fileSize = fileField.files[0].size / 1024 / 1024; // in MiB
                        if (fileSize > 2) {
                            $('.passport-file-error').text('file size must be less than 2mb');
                            // $(file).val(''); //for clearing with Jquery
                        } else {
                            // Proceed further
                            $(fileField).removeClass('form-control-warning');
                            $('.passport-file-error').text('');

                            $('.btnUploadKycPassport').html('uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                           //TODO
                            formData.append('passport',fileField.files[0]);
                            const passportformUpload = document.querySelector('#form-upload-passport');
                            let uploadURL = passportformUpload.dataset.url
                            //TODO


                            fetch(uploadURL ,{
                                method: 'POST' ,
                                body:formData,
                                headers:{'X-CSRF-Token': $('meta[name="_token"]').attr('content')},
                            }) .then(response => response.json())
                            .then(result =>{
                                //TODO
                                $('.btnUploadKycPassport').html(' <i class="fa fa-upload" aria-hidden="true"></i>');
                            })
                            .catch(error => {
                                console.error(error);
                                $('.btnUploadKycPassport').html(' <i class="fa fa-upload" aria-hidden="true"></i>');
                            });
                        }
                    }
                }
             });
    </script> 
    --}}
</body>

</html>