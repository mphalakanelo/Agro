<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>

    @include('layouts.partials.css-links')
    <link rel="stylesheet" type="text/css" href="{{ asset('template/src/plugins/jquery-asColorPicker/dist/css/asColorPicker.css') }}">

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
                                <h4>Case Type</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="">Business Compliance documents</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="" role="button">
                                Back
                            </a>
                        </div>
                    </div>
                </div>



                {{--- approve compliance documents---}}
                @can('view-kyc-documents')
                <section>
                    <div class="pd-20 card-box mb-30">

                        <h4 class="text-blue h4">Business Compliance Documents</h4>

                        <div class="row">
                            <div class="col-sm-6">
                                <label>Business Name</label>
                                <div class="form-group">
                                    <h6> {{$business->name}}</h6>
                                </div>

                                <label>Business Affidavit</label>
                                <div class="form-group">
                                    <a href="{{isset($business->businessComplianceDocument->affidavit) ? Storage::disk('s3')->url($business->businessComplianceDocument->affidavit ): '' }}" target="_blank">
                                        <h6>Click to Preview</h6>
                                    </a>
                                </div>

                                <label>Business CIPA Document </label>
                                <div class="form-group">
                                    <a href="{{isset($business->businessComplianceDocument->cipa_doc) ? Storage::disk('s3')->url($business->businessComplianceDocument->cipa_doc) : '' }}" target="_blank">
                                        <h6>Click to Preview</h6>
                                    </a>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-outline-primary  btnverifyComplianceDocument" data-url="{{route('business_compliance.verifyComplianceDocument', $business->businessComplianceDocument->id)}}" id="btnverifyComplianceDocument">
                                    Verify
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
                @endcan
                @include('layouts.partials.footer')
            </div>
        </div>
    </div>


    @include('layouts.partials.scripts')
    <!-- switchery js -->

    <script src="{{  asset('template/src/plugins/jquery-asColor/dist/jquery-asColor.js') }}"></script>
    <script src="{{  asset('template/src/plugins/jquery-asGradient/dist/jquery-asGradient.js') }}"></script>
    <script src="{{  asset('template/src/plugins/jquery-asColorPicker/jquery-asColorPicker.js') }}"></script>
    <script src="{{  asset('template/vendors/scripts/colorpicker.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>



    <script>
        $(function() {
            'use strict';
            var btnverifyComplianceDocument = $('.btnverifyComplianceDocument');

            var savingHtml = 'Veridying..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var saveText = 'Verify';

            btnverifyComplianceDocument.on('click', (e) => {
                e.preventDefault();
                //TODO

                var postURL = btnverifyComplianceDocument.data('url');
                //TODO
                var indexURL = "{{route('business_compliance.index')}}";
                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    beforeSend: function() {
                        btnverifyComplianceDocument.html(savingHtml);
                    },
                    success: (response) => {
                        //TODO
                        btnverifyComplianceDocument.html(saveText);
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });
                        window.location = indexURL;
                    },

                    error: (err) => {
                        btnverifyComplianceDocument.html(saveText);
                        $.toast({
                            heading: 'Error',
                            text: response.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                });
            });
        });
    </script>
</body>

</html>