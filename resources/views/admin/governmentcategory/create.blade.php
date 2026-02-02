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
                                <h4>Government Category</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.governmentcategory.index') }}">Government Category</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.governmentcategory.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Create New Category</h4>

                        </div>
                    </div>
                    <form class="form" id="gvcategory_form" action="{{ route('admin.governmentcategory.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input class="form-control" type="text" id="name" name="name" placeholder="Hospital">
                            @if ($errors->has('name'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                            <button type="submit" id="btnsubmit" class="btn btn-primary">Save</button>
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
    <script>
        $(document).ready(function() {

            $("#gvcategory_form").validate({
                ignore: [],
                rules: {
                    name: {
                        required: true,
                        minlength: 2,
                        maxlength: 15,
                    },
                },
                messages: {
                    name: {
                        required: "Please provide a Category Name",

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
                    var name = $("#name").val();
                    var btnsubmit = $("#btnsubmit");

                    const URL = $("#gvcategory_form").data("url");
                    //TODO
                    $.ajax({
                        type: "POST",
                        url: URL,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token()}}'
                        },
                        data: {
                            name: name,

                        },
                        dataType: "JSON",

                        beforeSend: function() {
                            $(btnsubmit).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },

                        success: function(response) {
                            $(btnsubmit).text('Save');
                            $.toast({
                                heading: 'Success',
                                text: 'Category has been Updated.',
                                showHideTransition: 'slide',
                                icon: 'success'

                            });

                            //TODO


                        },
                        error: function(err) {
                            $(btnsubmit).text('Save');
                            $.toast({
                                heading: 'Error',
                                text: 'Something went wrong, please try again later.',
                                howHideTransition: 'slide',
                                icon: 'error'
                            });
                            //TODO

                        }
                    });

                },


            });
        });
    </script>
</body>

</html>