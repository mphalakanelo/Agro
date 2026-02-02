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
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                                </ol>
                            </nav>
                        </div>
                        {{-- <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.users.index') }}" role="button">
                        Back
                        </a>

                    </div> --}}
                </div>
            </div>
            <!-- Default Basic Forms Start -->
            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Send SmS</h4>

                    </div>
                </div>
                <form class="form" id="sms_form" method="POST" data-url="{{ route('sendSms')}}">
                    @csrf
                    {{-- @method('PUT') --}}
                    @if($errors->any())
                    <ul>
                        @foreach($errors->all() as $error)
                        <li><strong>{{ $error }}</strong></li>
                        @endforeach
                        <ul>
                            @endif
                            @if(session('success'))
                            <strong>{{ session('success') }}</strong>
                            @endif
                            <div class="form-group">
                                <label for="to">Comma Separated Numbers</label>
                                <input class="form-control" type="tel" id="number" name='to' />
                                @if ($errors->has('to'))
                                <span class="help-block">
                                    <span class="text-danger">{{ $errors->first('to') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Message</label>
                                <textarea class="form-control" name='messages' type="text" id="messages" placeholder="Message"></textarea>
                                @if ($errors->has('messages'))
                                <span class="help-block">
                                    <span class="text-danger">{{ $errors->first('messages') }}</span>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-outline-primary" id="btnsubmit_sms">Send</button>
                                {{--<button type='submit'>Send</button>--}}
                            </div>
                </form>
            </div>


        </div>
        @include('layouts.partials.footer')
    </div>

    </div>


    @include('layouts.partials.scripts')
    <!-- switchery js -->
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}"></script>
    <script>
        $(document).ready(function() {
            $('#sms_form').validate({
                ignore: [],
                rules: {

                    number: {
                        required: true,
                        minlength: 8,

                    },
                    messages: {
                        required: true,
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
                    var number = $("#number").val();
                    var messages = $("#messages").val();
                    var btnsubmit_user = $("#btnsubmit_sms");

                    //TODO

                    const URL = $("#sms_form").data("url");
                    //TODO
                    $.ajax({
                        type: "POST",
                        url: URL,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token()}}'
                        },
                        data: {
                            number: number,
                            messages: messages,

                        },
                        dataType: "JSON",
                        beforeSend: function() {
                            $(btnsubmit_sms).html('Saving.. <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },
                        success: function(response) {
                            $(btnsubmit_sms).text('Send');
                            if (response.errorBag) {
                                //check if each field has any error

                                if (response.errorBag.email) {
                                    $('.email-error').text(response.errorBag.email);
                                    $(email).addClass('form-control-warning')
                                }

                            } else {

                                $(email).removeClass('form-control-warning');
                                $('.email-error').text('');

                                $.toast({
                                    heading: 'Success',
                                    text: 'User has been Added',
                                    icon: 'success',
                                    position: 'top-right',
                                });

                                //TODO
                            }
                        },
                        error: function(err) {
                            $(btnsubmit_user).text('Save');
                            $.toast({
                                heading: 'Error',
                                text: 'Something went wrong, User could not be Updated.',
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
    {{-- <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>
    --}}
</body>

</html>

{{-- <form method='POST'>
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li><strong>{{ $error }}</strong></li>
            @endforeach
        <ul>
    @endif
    @if(session('success'))
        <strong>{{ session('success') }}</strong>
    @endif
        <label for="to">Comma Separated Numbers</label>
        <input type='text' name='to' />
        <br>
        <label>Message</label>
        <textarea name='messages'></textarea>
        <br><br>
        <button type='submit'>Send</button>
        @csrf
</form> --}}