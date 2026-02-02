<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Botswana Services | Password Reset</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('template/vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('template/vendors/images/favicon-16x16.png') }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/style.css') }}">

</head>

<body>
    <div class="login-header box-shadow">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="brand-logo">
                <a href="login.html">
                    <img src="vendors/images/deskapp-logo.svg" alt="">
                </a>
            </div>
            <div class="login-menu">
                <ul>
                    <li><a href="{{ route('login')}}">Login</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('template/vendors/images/forgot-password.png') }}" alt="">
                </div>
                <div class="col-md-6">
                    <div class="login-box bg-white box-shadow border-radius-10">
                        <div class="login-title">
                            <h2 class="text-center text-primary">Reset Password</h2>
                        </div>
                        <h6 class="mb-20">Enter your new password, confirm and submit</h6>
                        <form>
                            <div class="input-group custom">
                                <input type="text" class="form-control form-control-lg" id="name" value="" placeholder="User name">
                                <div class="input-group-append custom">
                                    <span class="input-group-text"><i class="dw dw-padlock1"></i></span>
                                </div>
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
                            <div class="row align-items-center">
                                <div class="col-5">
                                    <div class="input-group mb-0">
                                        <!--
											use code for form submit
											<input class="btn btn-primary btn-lg btn-block" type="submit" value="Submit">
										-->
                                        <a class="btn btn-primary btn-lg btn-block" href="index.html">Submit</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- js -->
    <!-- js -->
    <script src="{{ asset('template/vendors/scripts/core.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/script.min.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/process.js') }}"></script>
    <script src="{{ asset('template/vendors/scripts/layout-settings.js') }}"></script>

    <script src="{{  asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script src="{{  asset('js/scripts/avatarUpload.js') }}" defer></script>
    <script src="{{  asset('template/src/plugins/cropperjs/dist/cropper.js') }}" defer></script>

    <script>
        $(document).ready(function() {
            $("#userprofileupdatepawwsord_form").validate({
                ignore: [],
                rules: {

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

                    const URL = $("#userprofileupdatepawwsord_form").data("url");
                    //TODO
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

                                //TODO
                            }
                        },
                        error: function(err) {
                            $(btnsubmit_password).text('Save & Update');
                            $.toast({
                                heading: 'Error',
                                text: 'Something went wrong, Password could not be Updated.',
                                icon: 'Error',
                                position: 'top-right',
                            });
                        }
                    });
                },
            });
        });
    </script>
</body>

</html>