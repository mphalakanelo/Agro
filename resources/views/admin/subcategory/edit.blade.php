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
                                <h4>Sub-Category</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.subcategory.index') }}">Sub-Category</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.subcategory.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Edit New Sub-Category</h4>

                        </div>
                    </div>
                    <form class="form" action="{{ route('admin.subcategory.update', $subcategory->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Category Name</label>
                            <select class='custom-select2 form-control' name="category" required>
                                <option value="">Select one</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id}}" {{$subcategory->category_id == $category->id  ? "selected" : ""}}>{{$category->name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('category'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('category') }}</span>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="name">Sub-Category Name</label>
                            <input class="form-control" type="text" name="name" placeholder="Cleaning" value="{{ $subcategory->name}}">
                            @if ($errors->has('name'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <input type="checkbox" name="status" checked class="switch-btn" id="switch-btn" data-color="#0099ff">
                            @if ($errors->has('status'))
                            <span class="help-block">
                                <span class="text-danger">{{ $errors->first('status') }}</span>
                            </span>
                            @endif

                        </div>

                        <div class="form-group">
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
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
            $('.cat_name').attr("disabled", "disabled");
            var switchElement = document.querySelector('.switch-btn');
            var init = new Switchery(switchElement);
        });
    </script>
</body>

</html>