<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>

    @include('layouts.partials.css-links')
    <link rel="stylesheet" type="text/css" href="{{ asset('template/src/plugins/jquery-asColorPicker/dist/css/asColorPicker.css') }}">

    <!-- switchery css -->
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
                                <h4>Case Type</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.support.case-type.index') }}">Case Type</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Index</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.support.case-type.index') }}" role="button">
                                Back
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Create New Case Type</h4>
                        </div>
                    </div>
                    <form class="form" id="_form" action="{{ route('admin.support.case-type.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input class="form-control" type="text" id="name" name="name" placeholder="type name">
                                    @if ($errors->has('name'))
                                    <span class="help-block">
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" type="text" id="description" name="description" placeholder="Description"></textarea>
                                    @if ($errors->has('description'))
                                    <span class="help-block">
                                        <span class="text-danger">{{ $errors->first('description') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="label" for="color_id">
                                        Case Color
                                    </label>
                                    <select class="select form-control category" id="color_id" name="color_id" style="width:100% !important;">
                                        <option value="">Select Color</option>
                                        @foreach($colors as $color)
                                        @if (in_array($color->id, $selectedColors))
                                        <option disabled> {{ $color->name }} : <small class="text-muted text-sm">color not available</small> </option>
                                        @else
                                        <option value="{{ $color->id }}">{{ $color->name }}</option>
                                        @endif

                                        @endforeach
                                    </select>
                                    @if ($errors->has('color_id'))
                                    <span class="help-block">
                                        <span class="text text-danger">{{ $errors->first('color_id') }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="reset" class="btn btn-secondary">Cancel</button>
                                    <button type="submit" id="btnsubmit" class="btn btn-outline-primary">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
            @include('layouts.partials.footer')
        </div>

    </div>


    @include('layouts.partials.scripts')
    <!-- switchery js -->

    <script src="{{  asset('template/src/plugins/jquery-asColor/dist/jquery-asColor.js') }}"></script>
    <script src="{{  asset('template/src/plugins/jquery-asGradient/dist/jquery-asGradient.js') }}"></script>
    <script src="{{  asset('template/src/plugins/jquery-asColorPicker/jquery-asColorPicker.js') }}"></script>
    <script src="{{  asset('template/vendors/scripts/colorpicker.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>


    <script>
        $(document).ready(function() {
            $("._form").validate({
                ignore: [],
                rules: {
                    name: {
                        required: true,
                        minlength: 2,
                        maxlength: 15,
                    },
                    description: {
                        required: true,
                    },
                    color: {
                        required: true,
                    },
                },
                messages: {
                    name: {
                        required: "Please provide a name for case type.",
                    },
                    description: {
                        required: "Please provide a description.",
                    },
                    name: {
                        required: "Please provide select a color.",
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
                },
            });
        });
    </script>
</body>

</html>