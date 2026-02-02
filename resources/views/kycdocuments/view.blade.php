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
                                <h4>KYC DOCUMENTS</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="">Business Compliance documents</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('user-kyc.documents') }}" role="button">
                                Back
                            </a>
                        </div>
                    </div>
                </div>

                <section>
                    <div class="pd-20 card-box mb-30">
                        <h4 class="text-blue h4">Business Compliance Documents</h4>

                        <div class="row">
                            <div class="col-sm-6">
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
                        </div>
                    </div>
                </section>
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
        <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
</body>

</html>