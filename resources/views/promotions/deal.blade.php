<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>
    @include('layouts.partials.css-links')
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
                                <h4>Promotions</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Index</li>
                                </ol>
                            </nav>
                        </div>
                    </div>

<<<<<<< HEAD
                    <section class="section">
                        <div class="pd-20 card-box mb-30">
                            <form class="form promotions_form" enctype="multipart/form-data" id="promotions_form" data-url="{{ route('promotions.store')}}">
                                @csrf
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Business/Company Name</label>
                                            <select class="custom-select2 form-control" id="businessname" name="businessname" style="width:100% !important;" >
                                                <option value="">Business/Company Name</option>
                                                @foreach($business as $business)
                                                    <option value="{{ $business->id }}" >{{ $business->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Validity Period</label>
                                            <input class="form-control name" type="text" id="validity" name="validity">
                                            <div class="text text-warning validity-error " id="validity-error"></div>
                                            @if ($errors->has('validity'))
                                                <span class="help-block">
                                                    <span class="text text-danger">{{ $errors->first('validity') }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Upload Promotion</label>
                                            <input type="file" class="form-control"  class="upload-catalog" name="upload-catalog" id="upload-catalog"/>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-outline-primary  btnUploadCatalog" id="btnSubmitDetails">
                                                    Save
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
=======
                    {{--<section>
                        <div class="pd-20 card-box mb-30">
                            <h4> Promotion specials</h4>
                                <div class="row">

                                        <div class="col-sm-6">
                                            <label>Upload Catalog</label>
                                            <div class="form-group">
                                               {{-- <input type="file" class="form-control"  class="upload-catalog" name="upload-catalog" id="upload-catalog" data-url="{{ route('business_compliance.btnUploadCatalog',$business->uuid) }}" />
                </div>
                <div class="col-sm-6">
                    <button type="submit" class="btn btn-outline-primary  btnUploadCatalog" id="btnUploadCatalog">
                        Upload
                    </button>
                </div>
            </div>
        </div>
    </div>
    </section>--}}

    <section class="section">
        <div class="pd-20 card-box mb-30">
            <form class="form promotions_form" enctype="multipart/form-data" id="promotions_form" data-url="{{ route('promotions.store')}}">
                @csrf
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="name">Business/Company Name</label>
                            <select class="custom-select2 form-control" id="businessname" name="businessname" style="width:100% !important;">
                                <option value="">Business/Company Name</option>
                                @foreach($business as $business)
                                <option value="{{ $business->id }}">{{ $business->name }}</option>
                                @endforeach
                            </select>
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Validity Period</label>
                            <input class="form-control name" type="text" id="validity" name="validity">
                            <div class="text text-warning validity-error " id="validity-error"></div>
                            @if ($errors->has('validity'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('validity') }}</span>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Upload Promotion</label>
                            <input type="file" class="form-control" class="upload-catalog" name="upload-catalog" id="upload-catalog" />
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-outline-primary  btnUploadCatalog" id="btnSubmitDetails">
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    </div>
    </div>
    @include('layouts.partials.footer')
    </div>
    </div>
    @include('layouts.partials.scripts')

    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
    <script src="{{ asset('template/src/plugins/select2/dist/js/select2.min.js') }}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script src="{{ asset('js/scripts/business/logoUpload.js') }}" defer></script>

    <script>
        "use strict";
        function getServices() {
            var servicesDisplay = $('.services-display');
            const getURL = servicesDisplay.data('url');

            $.get(getURL)
                .done((data, textStatus, xhr) => {
                    servicesDisplay.empty();
                    servicesDisplay.append(data.htmlOutput)
                })
                .fail((err) => {
                    console.error(err);
                });
        }

<<<<<<< HEAD
        $(function () {
            $('.btnUploadCatalog').on('click',  (e) => {
                //console.log('clicked')
                var image = document.getElementById ('upload-catalog');
=======
        $(function() {
            $('.btnUploadCatalog').on('click', (e) => {
                //TODO
                var image = document.getElementById('upload-catalog');
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d

                var filePath = image.value;
                var filesize = parseFloat(image.files[0].size / (1024 * 1024)).toFixed(2);

                // Allowing file type
                var allowedExtensions = /(\.png|\.jpg|\.jpeg)$/i,
                    sizelimit = 2; //kilobyte
                if (!allowedExtensions.exec(filePath)) {
                    image.value = '';
                    $.toast({
                        heading: 'Warning',
                        text: 'Only accept png/jpg files',
                        icon: 'Warning',
                        position: 'top-right'
                    });

                } else if (filesize > sizelimit) {
                    $.toast({
                        heading: 'Warning',
                        text: 'Your file should be less than 2MB.',
                        icon: 'Warning',
                        position: 'top-right'
                    });
                } else {
                    uploadImageFunction();
                }
            });

<<<<<<< HEAD
            function uploadImageFunction(){
=======
            function uploadImageFunction() {
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d

                $('#promotions_form').validate({
                    ignore: [],
                    rules: {
                        businessname: {
                            required: true,
                            minlength: 1,
                            maxlength: 30,
                        },
                        validity: {
                            required: true,
                            minlength: 1,
                            maxlength: 30,

                        },
                        message: {
                            required: true,
                        },
                    },
                    messages: {
                        name: {
                            required: "Please provide a Business Name",
                        },
                        validity: {
                            required: "Please provide a Validity Period",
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
                        var validity = $("#validity").val();
                        var business_id = $("#businessname").val();
                        var btnSubmitDetails = $("#btnSubmitDetails");
                        var uploadImage = document.getElementById("upload-catalog").files[0];
                        var uploadingHtml = 'Uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
                        var uploadText = 'Upload';
                        var fd = new FormData();

                        const URL = "{{ route('promotions.store') }}";

                        fd.append("image", uploadImage);
                        fd.append("business_id", business_id);
                        fd.append("validity", validity);

                        $.ajax({
                            type: "POST",
                            url: URL,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token()}}'
                            },
                            dataType: "JSON",
                            contentType: false,
                            processData: false,
                            data: fd,
                            beforeSend: function() {
                                $(btnSubmitDetails).html('Saving.. <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                            },
<<<<<<< HEAD
                            success: function (response) {
=======
                            success: function(response) {
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d

                                $(btnSubmitDetails).text('Save');
                                if (response.errorBag) {
                                    //check if each field has any error
                                    if (response.errorBag.businessname) {
                                        $('.businessname-error').text(response.errorBag.businessname);
                                        $(businessname).addClass('form-control-warning')
                                    }

                                    if (response.errorBag.validity) {
                                        $('.validity-error').text(response.errorBag.validity);
                                        $(validity).addClass('form-control-warning')
                                    }
                                } else {
                                    $(businessname).removeClass('form-control-warning');
                                    $('.businessname-error').text('');

                                    $(validity).removeClass('form-control-warning');
                                    $('.validity-error').text('');

                                    $.toast({
                                        heading: 'Success',
                                        text: 'Promotion has been Added',
                                        icon: 'success',
                                        position: 'top-right',
                                    });

                                    //TODO
                                }
                            },
<<<<<<< HEAD
                            error: function(err){
                                //console.log('fail');
=======
                            error: function(err) {
                                //TODO
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
                                $(btnSubmitDetails).text('Save');
                                $.toast({
                                    heading: 'Error',
                                    text: 'Something went wrong, Promotion could not be Updated.',
                                    icon: 'Error',
                                    position: 'top-right',
                                });

                            }
                        });
                    },
                });
            }
        });
<<<<<<< HEAD
</script>
=======
    </script>
</body>

</html>
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
