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
    <!-- select 2 css -->
    <link rel="stylesheet" href="{{ asset('template/src/plugins/select2/dist/css/select2.min.css') }}">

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
                                <h4>Business</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('business.registeredBusinesses') }}">My Registered Businesses</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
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
                <!-- Default Basic Forms Start -->
                <div>
                    <section>
                        <div class="row justify-content-center">
                            <div class="col-sm-6">
                                <div class="pd-20 card-box mb-30">
                                    <form class="logoForm" id="logoForm" enctype="multipart/form-data" method="POST">
                                        <div class="row">

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <div class="profile-photo">

                                                        <div class="img-container">
                                                            <img src="{{ isset($business->logo_url) ? Storage::disk('s3')->url($business->logo_url) : 'https://via.placeholder.com/150' }}" class="avatar-photo" id="avatar-photo">
                                                        </div>
                                                        <div class="img-input">
                                                            <input id="logo-input" name="logo-input" class="logo-input" type="file" style="position: fixed; top: -100em">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 center">
                                                <div class="form-group">
                                                    <span class="btn btn-outline-dark btn-sm btn-rounded edit-avatar btnOpenFileDialog"><i class="icon-copy fa fa-folder-open"></i></span>
                                                    @if(is_string($business->logo_url))
                                                    <span class="btn btn-outline-danger btn-sm btn-rounded btnRemoveLogo" data-url="{{ route('business.clearLogo',$business->uuid) }}"><i class="icon-copy fa fa-trash-o" aria-hidden="true"></i></span>
                                                    @endif

                                                    <button type="submit" class="btn btn-outline-info btn-sm btn-rounded btnUploadLogo" data-url="{{ route('business.uploadLogo',$business->uuid) }}"><i class="icon-copy fa fa-upload" aria-hidden="true"></i></button>

                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <p class="fileUploadError"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section>
                        <div class="pd-20 card-box mb-30">
                            <form class="basic-information-form" id="basic-information-form" data-url="{{ route('business.updateBasicInformation',$business->uuid) }}">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input class="form-control name" type="text" name="name" id="name" value="{{ $business->name }}">
                                            <div class="text text-warning business-name-error " id="business-name-error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea class="_editor form-control description" name="description" id="description">
                                                {!! $business->description !!}
                                            </textarea>
                                            <div class="text text-warning business-description-error form-control-feedback" id="business-description-error"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-outline-primary btnEditBasicInformation">Save</button>
                                        <button type="button" class="btn btn-outline-secondary">Clear</button>
                                    </div>

                                </div>

                            </form>
                        </div>
                    </section>

                    <section>
                        <div class="pd-20 card-box mb-30">

                            <div class="row">
                                <div class="col-sm-12">
                                    <button class="btn btn-outline-info btn-sm btn-rounded float-right btnShowAddCategories" type="button"><i class="fa fa-plus" aria-hidden="true"></i> Add Service</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 mb-3 mt-2 p-2">
                                    <ul class="list-group list-unstyled services-display" data-url="{{ route('business.displaySelectedCategories',$business->uuid) }}">

                                    </ul>
                                </div>
                            </div>

                        </div>
                    </section>

                    <section>
                        <div class="pd-20 card-box mb-30">
                            @if(count($business->branches) < 1) <div class="row">
                                <div class="col-sm-12">
                                    <button class="btn btn-outline-info btn-sm btn-rounded float-right btnShowAddBranches" type="button"><i class="fa fa-plus" aria-hidden="true"></i> Add Branch Information</button>
                                </div>
                        </div>
                        @endif
                        <div class="row">
                            @foreach ($business->branches as $branch)
                            <div class="col-sm-12 branch-{{ $branch->id }}" id="branch-{{ $branch->id }}">
                                <div class="row mb-3 mt-2 p-2">
                                    <div class="col-sm-12">
                                        <h6>
                                            <span class="text text-dark">
                                                <i class="fa fa-map-pin" aria-hidden="true"></i>
                                            </span>
                                            Branch : {{ $branch->location->name }}
                                            <div class="float-right p-2">
                                                <a href="{{ route('business.branch.edit',base64_encode($branch->id)) }}" type="button" class="btn btn-outline-success btn-sm btn-rounded"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                                                <button type="button" class="btn btn-outline-danger btn-sm btn-rounded btnRemoveBranch" data-url="{{ route('business.branch.delete',base64_encode($branch->id)) }}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                            </div>
                                        </h6>
                                    </div>
                                    <div class="col-sm-12 mb-30">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="row">
                                                    <div class="col-sm-3">
                                                        <p class="mb-0">Street Name</p>
                                                    </div>
                                                    <div class="col-sm-9 text-secondary">
                                                        {{ $branch->street_name }}
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="row">
                                                    <div class="col-sm-3">
                                                        <p class="mb-0">Plot Number</p>
                                                    </div>
                                                    <div class="col-sm-9 text-secondary">
                                                        {{ $branch->plot_number }}
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="row">
                                                    <div class="col-sm-3">
                                                        <p class="mb-0">Building Name</p>
                                                    </div>
                                                    <div class="col-sm-9 text-secondary">
                                                        {{ $branch->building_name }}
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="row">
                                                    <div class="col-sm-3">
                                                        <p class="mb-0">Office Number</p>
                                                    </div>
                                                    <div class="col-sm-9 text-secondary">
                                                        {{ $branch->office_number }}
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                </div>
                </section>

                <section>
                    <div class="pd-20 card-box mb-30">
                        <h4>Contact Information</h4>
                        <form class="contact-information-form" id="contact-information-form" data-url="{{ route('business.updateContactInformation',base64_encode($business->contacts->id)) }}">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="primary_cellphone">
                                            Primary Mobile Number
                                        </label>
                                        <input type="text" value="{{ (isset($business->contacts->primary_cellphone) ? $business->contacts->primary_cellphone : '') }}" name="primary_cellphone" id="primary_cellphone" class="form-control primary_cellphone">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="secondary_cellphone">
                                            Secondary Mobile Number
                                        </label>
                                        <input type="text" value="{{ (isset($business->contacts->secondary_cellphone) ? $business->contacts->secondary_cellphone : '') }}" name="secondary_cellphone" id="secondary_cellphone" class="form-control secondary_cellphone">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="primary_email">
                                            Primary Email
                                        </label>
                                        <input type="text" value="{{ (isset($business->contacts->primary_email) ? $business->contacts->primary_email : '') }}" name="primary_email" id="primary_email" class="form-control primary_email">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="secondary_email">
                                            Secondary Email
                                        </label>
                                        <input type="text" value="{{ (isset($business->contacts->secondary_email) ? $business->contacts->secondary_email : '') }}" name="secondary_email" id="secondary_email" class="form-control secondary_email">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="primary_landline">
                                            Primary Landline
                                        </label>
                                        <input type="text" value="{{ (isset($business->contacts->primary_landline) ? $business->contacts->primary_landline : '') }}" name="primary_landline" id="primary_landline" class="form-control primary_landline">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="label" for="secondary_landline">
                                            Secondary Landline
                                        </label>
                                        <input type="text" value="{{ (isset($business->contacts->secondary_landline) ? $business->contacts->secondary_landline : '') }}" name="secondary_landline" id="secondary_landline" class="form-control secondary_landline">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-outline-primary btnSubmitContactInformation">
                                    Save
                                </button>
                                <button type="button" class="btn btn-outline-secondary">Clear</button>
                            </div>
                        </form>
                    </div>
                </section>
                <section>
                    <div class="pd-20 card-box mb-30">
                        <form class="box-name-form" id="box-name-form" data-url="{{ route('business.updateBoxName',base64_encode($business->postalAddress->id)) }}">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="label" for="box_name">
                                            Postal Box Name
                                        </label>
                                        @if (isset($business->postalAddress->box_name))
                                        <input type="text" name="box_name" id="box_name" value="{{ $business->postalAddress->box_name }}" class="form-control boxName">
                                        @else
                                        <input type="text" name="box_name" id="box_name" class="form-control boxName">
                                        @endif

                                        <div class="text text-warning box-name-error " id="box-name-error"></div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-outline-primary  btnSubmitBoxName">
                                        Save
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary">Clear</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>

                <section>
                    <div class="pd-20 card-box mb-30">
                        <h4> Business Compliance Documents</h4>
                        <div class="row">

                            <div class="col-sm-6">
                                <label>Upload Affidavit</label>
                                <div class="form-group">
                                    <input type="file" class="form-control" class="upload-affidavit" name="upload-affidavit" id="upload-affidavit" data-url="{{ route('business_compliance.uploadAffidavit',$business->uuid) }}" />
                                </div>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-outline-primary  btnUploadAffidavit" id="btnUploadAffidavit">
                                        Upload
                                    </button>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label>Upload CIPA Document </label>
                                <div class="form-group">
                                    <input type="file" class="form-control" value="" class="upload-cipa-document" name="upload-cipa-document" id="upload-cipa-document" data-url="{{ route('business_compliance.uploadCipaDocument',$business->uuid) }}" />
                                </div>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-outline-primary  btnUploadCipaDocument">
                                        Upload
                                    </button>
                                </div>
                            </div>


                        </div>
                    </div>
                </section>

                <section>
                    <div class="pd-20 card-box mb-30">
                        <h4>Operating Hours
                            @if(count($business->operatingHours) >= 1)
                            <div class="float-right p-2">
                                <a href="{{ route('business.editWorkingHours',$business->uuid) }}" type="button" class="btn btn-outline-success btn-sm btn-rounded"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                            </div>
                            @endif
                        </h4>
                        @if(count($business->operatingHours) < 1) <div class="row">
                            <div class="col-sm-12">
                                <button class="btn btn-outline-info btn-sm btn-rounded float-right btnShowAddWorkingHours" type="button"><i class="fa fa-plus" aria-hidden="true"></i> Add Working Hours Information</button>
                            </div>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-check mb-6 ">
                                <div class="row align-items-center form-check-readonly">

                                    <table class="table text-sm mb-0">
                                        <tbody>
                                            @foreach ($business->operatingHours as $operatingHour)
                                            <tr>
                                                <th class="pl-0 border-0">{{ $operatingHour->workDay->name }}</th>
                                                @if ($operatingHour->opening_hours != null)
                                                <td class="pr-0 text-right border-0">{{ $operatingHour->opening_hours }} - {{ $operatingHour->closing_hours }}</td>
                                                @else
                                                <td class="pr-0 text-right text-danger border-0"><span> Closed </span></td>
                                                @endif
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            </section>
            <section>
                <div class="pd-20 card-box mb-30">
                    <form class="social-media-information-form" id="social-media-information-form" data-url="{{ route('business.updateSocialMediaInformation',base64_encode($business->socialMedia->id)) }}">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="label" for="website">
                                        <span class="text text-dark"> <i class="fa fa-internet-explorer" aria-hidden="true"></i> Website
                                    </label>
                                    @if (isset($business->socialMedia->website))
                                    <input type="text" name="website" value="{{ $business->socialMedia->website }}" id="website" class="form-control website">
                                    @else
                                    <input type="text" name="website" id="website" class="form-control website">
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="label" for="facebook_url">
                                        <span class="text text-info"><i class="fa fa-facebook-official" aria-hidden="true"></i></span> Facebook
                                    </label>
                                    @if (isset($business->socialMedia->facebook_url))
                                    <input type="text" name="facebook_url" value="{{ $business->socialMedia->facebook_url }}" id="facebook_url" class="form-control facebook_url">
                                    @else
                                    <input type="text" name="facebook_url" id="facebook_url" class="form-control facebook_url">
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="label" for="instagram_url">
                                        <span class="text text-danger"><i class="fa fa-instagram" aria-hidden="true"></i><span></span> Instagram
                                    </label>
                                    @if (isset($business->socialMedia->instagram_url))
                                    <input type="text" name="instagram_url" value="{{ $business->socialMedia->instagram_url }}" id="instagram_url" class="form-control instagram_url">
                                    @else
                                    <input type="text" name="instagram_url" id="instagram_url" class="form-control instagram_url">
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="label" for="twitter_url">
                                        <span class="text text-info"><i class="fa fa-twitter" aria-hidden="true"></i></span> Twitter
                                    </label>
                                    </label>
                                    @if (isset($business->socialMedia->twitter_url))
                                    <input type="text" name="twitter_url" value="{{ $business->socialMedia->twitter_url }}" id="twitter_url" class="form-control twitter_url">
                                    @else
                                    <input type="text" name="twitter_url" id="twitter_url" class="form-control twitter_url">
                                    @endif

                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="label" for="linkedin_url">
                                        <span class="text text-primary"><i class="fa fa-linkedin-square" aria-hidden="true"></i></span> LinkedIn
                                    </label> </label>
                                    @if (isset($business->socialMedia->linkedin_url))
                                    <input type="text" name="linkedin_url" value="{{ $business->socialMedia->linkedin_url }}" id="linkedin_url" class="form-control linkedin_url">
                                    @else
                                    <input type="text" name="linkedin_url" id="linkedin_url" class="form-control linkedin_url">
                                    @endif

                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="label" for="youtube_url">
                                        <span class="text text-primary"><i class="fa fa-youtube" aria-hidden="true"></i></span> YouTube
                                    </label>
                                    </label>
                                    @if (isset($business->socialMedia->youtube_url))
                                    <input type="text" name="youtube_url" value="{{ $business->socialMedia->youtube_url }}" id="youtube_url" class="form-control youtube_url">
                                    @else
                                    <input type="text" name="youtube_url" id="facebook_url" class="form-control youtube_url">
                                    @endif

                                </div>
                            </div>
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-outline-primary btnSubmitSocialMediaInformation">Save</button>
                                <button type="button" class="btn btn-outline-secondary">Clear</button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.partials.footer')
    @include('business.components.create-category-modal',['categories' => $categories,'uuid' => $business->uuid,'selectedCategory' => $arrayCategoryID]);
    @include('business.components.create-branches-modal',['locations' => $locations, 'uuid' => $business->uuid])
    @include('business.components.create_working_hours_modal',[ 'daysOfTheWeek' => $daysOfTheWeek,'uuid'=> $business->uuid ])
    @include('layouts.partials.scripts')
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
    <script src="{{ asset('template/src/plugins/select2/dist/js/select2.min.js') }}" defer></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script src="{{ asset('js/scripts/business/logoUpload.js') }}" defer></script>

    <script>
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
    </script>
<<<<<<< HEAD
<!--Affidavit fuctions-->
<script>
    $(function () {
        $('.btnUploadAffidavit').on('click',  (e) => {
            //console.log('clicked')
        var affidavit = document.getElementById ('upload-affidavit');

        var filePath = affidavit.value;
        var filesize = parseFloat(affidavit.files[0].size / (1024 * 1024)).toFixed(2);

         // Allowing file type
         var allowedExtensions = /(\.pdf)$/i, sizelimit = 2;//kilobyte
         if(!allowedExtensions.exec(filePath)){
            affidavit.value = '';
            $.toast({
                    heading: 'Warning',
                    text: 'Only accept pdf files',
                    icon: 'Warning',
                    position: 'top-right'
                         });

        } else if(filesize > sizelimit){
            $.toast({
                    heading: 'Warning',
                    text: 'Your file should be less than 2MB.',
                    icon: 'Warning',
                    position: 'top-right'
                         });
        }
        else{
            uploadAffidavitFunction();
        }
=======
    <!--Affidavit fuctions-->
    <script>
        $(function() {
            $('.btnUploadAffidavit').on('click', (e) => {
                //TODO
                var affidavit = document.getElementById('upload-affidavit');

                var filePath = affidavit.value;
                var filesize = parseFloat(affidavit.files[0].size / (1024 * 1024)).toFixed(2);

                // Allowing file type
                var allowedExtensions = /(\.pdf)$/i,
                    sizelimit = 2; //kilobyte
                if (!allowedExtensions.exec(filePath)) {
                    affidavit.value = '';
                    $.toast({
                        heading: 'Warning',
                        text: 'Only accept pdf files',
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
                    uploadAffidavitFunction();
                }
            });
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
        });
    </script>
    <script>
        function uploadAffidavitFunction() {
            var uploadAffidavit = $('#upload-affidavit');
            var uploadingHtml = 'Uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var uploadText = 'Upload';

            //TODO

            const fileField = document.getElementById("upload-affidavit");
            if (document.getElementById("upload-affidavit").files.length == 0) {

<<<<<<< HEAD
                    //console.log("no files selected");
                }
                else{
                    var formData = new FormData();
                    formData.append('affidavit', document.getElementById("upload-affidavit").files[0]);
=======
                //TODO
            } else {
                var formData = new FormData();
                formData.append('affidavit', document.getElementById("upload-affidavit").files[0]);
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d

                var uploadURL = $(uploadAffidavit).data('url');

<<<<<<< HEAD
                    //console.log(uploadURL)
=======
                //TODO
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d

                fetch(uploadURL, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                    })
                    .then(response => response.json())
                    .then($('.btnUploadAffidavit').html(uploadingHtml))
                    .then(result => {
                        $('.btnUploadAffidavit').html(uploadText);

<<<<<<< HEAD
                       // console.log('Success:', result);
=======
                        //TODO
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
                        $.toast({
                            heading: 'Success',
                            text: result.message,
                            icon: 'Success',
                            position: 'top-right'
                        });

                    })
                    .catch(error => {
                        console.error('Error:', error);
                        $.toast({
                            heading: 'Warning',
                            text: error.message,
                            icon: 'Warning',
                            position: 'top-right'
                        });
                    });
            }
<<<<<<< HEAD
 </script>
<!--Cipa documents-->
<script>
    $(function () {
        $('.btnUploadCipaDocument').on('click',  (e) => {
            //console.log('clicked');
        var cipa= document.getElementById ('upload-cipa-document');

        var filePath = cipa.value;
        var filesize = parseFloat(cipa.files[0].size / (1024 * 1024)).toFixed(2);


         // Allowing file type
         var allowedExtensions = /(\.pdf)$/i, sizelimit = 2;//kilobyte

         if(!allowedExtensions.exec(filePath)){
            cipa.value = '';
            $.toast({
                heading: 'Warning',
                text: 'Please upload file having extensions .pdf only.',
                icon: 'Warning',
                position: 'top-right'
            });
        } else if(filesize > sizelimit){
            $.toast({
                heading: 'Warning',
                text: 'Please upload file of size 2MB.',
                icon: 'Warning',
                position: 'top-right'
            });
        }
        else{
            uploadCipaFunction();
        }
        });
    });
</script>
<script>
    function uploadCipaFunction(){
         var uploadCipaDocument = $('#upload-cipa-document');

         var uploadingHtml = 'Uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
         var uploadText = 'Upload';
       // console.log('btnUploadCipaDocument clicked')
        const formData = new FormData();
        const fileField = document.getElementById("upload-cipa-document");

        if(document.getElementById("upload-cipa-document").files.length == 0 ){

           // console.log("no files selected");
=======
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
        }
    </script>
    <!--Cipa documents-->
    <script>
        $(function() {
            $('.btnUploadCipaDocument').on('click', (e) => {
                //TODO
                var cipa = document.getElementById('upload-cipa-document');

                var filePath = cipa.value;
                var filesize = parseFloat(cipa.files[0].size / (1024 * 1024)).toFixed(2);


                // Allowing file type
                var allowedExtensions = /(\.pdf)$/i,
                    sizelimit = 2; //kilobyte

<<<<<<< HEAD
                //console.log('Success:', result);
=======
                if (!allowedExtensions.exec(filePath)) {
                    cipa.value = '';
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
                    $.toast({
                        heading: 'Warning',
                        text: 'Please upload file having extensions .pdf only.',
                        icon: 'Warning',
                        position: 'top-right'
                    });
                } else if (filesize > sizelimit) {
                    $.toast({
                        heading: 'Warning',
                        text: 'Please upload file of size 2MB.',
                        icon: 'Warning',
                        position: 'top-right'
                    });
                } else {
                    uploadCipaFunction();
                }
            });
        });
    </script>
    <script>
        function uploadCipaFunction() {
            var uploadCipaDocument = $('#upload-cipa-document');

            var uploadingHtml = 'Uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var uploadText = 'Upload';
            //TODO
            const formData = new FormData();
            const fileField = document.getElementById("upload-cipa-document");

            if (document.getElementById("upload-cipa-document").files.length == 0) {

                //TODO
            } else {
                formData.append('cipa', document.getElementById("upload-cipa-document").files[0]);

                var uploadURL = $(uploadCipaDocument).data('url');

                //TODO

                fetch(uploadURL, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                    })
                    .then(response => response.json())
                    .then($('.btnUploadCipaDocument').html(uploadingHtml))
                    .then(result => {
                        $('.btnUploadCipaDocument').html(uploadText);

                        //TODO
                        $.toast({
                            heading: 'Success',
                            text: result.message,
                            icon: 'Success',
                            position: 'top-right'
                        });
                    })
                    .catch(error => {
                        //console.error('Error:', error);
                        $.toast({
                            heading: 'Warning',
                            text: error.message,
                            icon: 'Warning',
                            position: 'top-right'
                        });
                    });
            }
        }
    </script>
    <script>
        $(function() {
            "use strict";

            var loaderSm = $('.loader-sm');
            loaderSm.hide();
            getServices();

            //html
            var savingHtml = 'Saving..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var saveText = 'Save';

            //btns
            var btnEditBasicInformation = $('.btnEditBasicInformation');
            var btnShowAddCategories = $('.btnShowAddCategories');
            var btnSaveCategory = $('.btnSaveCategory');
            var btnShowAddBranches = $('.btnShowAddBranches');
            var btnSubmitSocialMediaInformation = $('.btnSubmitSocialMediaInformation');
            var btnSubmitBoxName = $('.btnSubmitBoxName');
            var btnSubmitContactInformation = $('.btnSubmitContactInformation');
            var btnRemoveBusinessCategory = $('.btnRemoveBusinessCategory');
            var btnRemoveBranch = $('.btnRemoveBranch');
            var btnShowAddWorkingHours = $('.btnShowAddWorkingHours');


            //modals
            var addCategoryModal = $('#create-category-modal');
            var addBranchesModal = $('#create-branches-modal');
            var addWorkingHoursModal = $('#create-working-hours-modal');

            //forms
            var boxNameForm = $('#box-name-form');
            var branchesForm = $('#branchesForm');
            var socialMediaInformationForm = $('#social-media-information-form');
            var basicInformationForm = $('#basic-information-form');
            var contactInformationForm = $('#contact-information-form');


            $('.category').select2({
                dropdownParent: $('#create-category-modal')
            });

            //basic information submit handling
            $(basicInformationForm).validate({
                ignore: [],
                rules: {
                    name: {
                        required: true,
                        minlength: 2,
                        maxlength: 150,
                    },
                    description: {
                        maxlength: 500
                    },
                },
                messages: {
                    name: {
                        required: "Please provide your company name",
                        minlength: "Enter at least {2} characters",
                        maxlength: "We do not store names that long",
                    },
                    description: {
                        maxlength: "We do not store description that long",
                    },
                },
                //display error alert on form submit
                invalidHandler: (event, validator) => {
                    $('html, body').animate({
                        scrollTop: $(validator.errorList[0].element).offset().top - 200
                    }, 1000);
                },
                submitHandler: (form) => {

                    const updateBasicInformationUrl = basicInformationForm.data('url');
                    var businessName = $('#name');
                    var businessDescription = $('#description');
                    $.ajax({
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        url: updateBasicInformationUrl,
                        data: {
                            name: businessName.val(),
                            description: businessDescription.val(),
                        },
                        dataType: 'JSON',
                        beforeSend: function() {
                            $(btnEditBasicInformation).html('Saving..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },
                        success: (response) => {
                            if (response.errorBag) {
                                //check if each field has an error
                                if (response.errorBag.name) {
                                    $('.business-name-error').text(response.errorBag.name);
                                    $(businessName).addClass('form-control-warning');
                                }

                                if (response.errorBag.description) {
                                    $('.business-description-error').text(response.errorBag.description);
                                    $(businessDescription).addClass('form-control-warning');
                                }

                            } else {

                                $('.business-name-error').text('');
                                $('.business-description-error').text('');

                                $(businessName).removeClass('form-control-warning');
                                $(businessName).addClass('form-control-success');

                                $(businessDescription).removeClass('form-control-warning');
                                $(businessDescription).addClass('form-control-success');

                                $(btnEditBasicInformation).text('Save');

                                setTimeout(() => {

                                    $(businessName).removeClass('form-control-success');
                                    $(businessDescription).removeClass('form-control-success');

                                }, 4000);

                            }
                        },
                        error: (err) => {
                            $(btnEditBasicInformation).text('Save');
                            console.error(err);
                        }
                    });

                },
            });

            $(document).on('click', '.btnRemoveBusinessCategory', (event) => {
                //TODO

                var deleteUrl = $(event.target).attr('data-url');
                var category = $(event.target).attr('data-category');
                var pivot = $(event.target).attr('data-pivot-category');
                setTimeout(() => {
                    $.ajax({
                        type: "DELETE",
                        url: deleteUrl,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        data: {
                            category: category,
                            pivot: pivot,
                        },
                        beforeSend: function() {
                            event.target.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
                        },
                        dataType: "JSON",
                        success: function(response) {
                            getServices();
                            event.target.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i>';
                            let el = response.element;
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                icon: 'success',
                                position: 'top-right'
                            });
<<<<<<< HEAD
                            //console.log(response);
                           /*  setTimeout(() => {
                                $("."+el).remove();
                            }, 1000); */
                      },
                      error: (err) =>{
                            getServices();
                            event.target.innerHTML ='<i class="fa fa-trash" aria-hidden="true"></i>';
                            //console.log(err.message);
=======
                        },
                        error: (err) => {
                            getServices();
                            event.target.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i>';
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
                            $.toast({
                                heading: 'Error',
                                text: err.message,
                                icon: 'Error',
                                position: 'top-right'
                            });
                        }
                    });
                }, 1000);
            });

            $(btnSubmitSocialMediaInformation).on('click', (e) => {
                e.preventDefault();
                const updateURL = $(socialMediaInformationForm).data('url');
                var websiteUrl = $('.website').val();
                var facebookValue = $('.facebook_url').val();
                var instagramValue = $('.instagram_url').val();
                var twitterValue = $('.twitter_url').val();
                var linkedInValue = $('.linkedin_url').val();
                var youtubeValue = $('.youtube_url').val();
                $.ajax({
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    dataType: "JSON",
                    url: updateURL,
                    data: {
                        websiteUrl: websiteUrl,
                        facebookValue: facebookValue,
                        instagramValue: instagramValue,
                        twitterValue: twitterValue,
                        linkedInValue: linkedInValue,
                        youtubeValue: youtubeValue
                    },
                    beforeSend: function() {
                        $(btnSubmitSocialMediaInformation).html(savingHtml);
                    },
                    success: (response) => {
                        $(btnSubmitSocialMediaInformation).html(saveText);
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });
                    },
                    error: (err) => {
                        console.error(err);
                        $(btnSubmitSocialMediaInformation).html(saveText);
                        $.toast({
                            heading: 'Error',
                            text: 'Something went wrong, please try again later.',
                            icon: 'Error',
                            position: 'top-right'
                        });
                    },
                });
            });

            btnSubmitContactInformation.on('click', (e) => {
                e.preventDefault();
                var cellphone = $('.primary_cellphone');
                var secondaryCellphone = $('.secondary_cellphone');
                var email = $('.primary_email');
                var secondaryEmail = $('.secondary_email');
                var landline = $('.primary_landline');
                var secondaryLandline = $('.secondary_landline');

                var postURL = contactInformationForm.data('url');

                var formData = {
                    cellphone: cellphone.val(),
                    secondary_cellphone: secondaryCellphone.val(),
                    primary_email: email.val(),
                    secondary_email: secondaryEmail.val(),
                    primary_landline: landline.val(),
                    secondary_landline: secondaryLandline.val(),
                };

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnSubmitContactInformation.html(savingHtml);
                    },
                    success: (response) => {
                        btnSubmitContactInformation.html(saveText);
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });

                    },
                    error: (err) => {
                        btnSubmitContactInformation.html(saveText);
                        $.toast({
                            heading: 'Error',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                })
            });

            $(btnSubmitBoxName).on('click', (e) => {

                e.preventDefault();
                var boxName = $('.boxName');
                const boxNameUrl = $(boxNameForm).data('url');

                if (boxName.val() == '' || boxName.val() == null) {
                    $(boxName).addClass('form-control-warning');
                    $('.box-name-error').text('box name cannot be empty');
                } else {
                    $(boxName).removeClass('form-control-warning');
                    $('.box-name-error').text('');


                    $.ajax({
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        dataType: "JSON",
                        url: boxNameUrl,
                        data: {
                            boxName: boxName.val(),
                        },
                        beforeSend: function() {
                            $(btnSubmitBoxName).html(savingHtml);
                        },
                        success: (response) => {

                            if (response.errorBag) {
                                //check if each field has any error
                                $('.box-name-error').text(response.errorBag.boxName);
                                $(boxName).addClass('form-control-warning');

                            } else {

                                $(boxName).removeClass('form-control-warning');
                                $('.box-name-error').text('');

                                $(boxName).addClass('form-control-success');
                                setTimeout(() => {
                                    $(boxName).removeClass('form-control-success');
                                }, 4000);


                                $(btnSubmitBoxName).html(saveText);
                                $.toast({
                                    heading: 'Success',
                                    text: response.message,
                                    icon: 'success',
                                    position: 'top-right'
                                });
                            }
                        },
                        error: (err) => {
                            $(btnSubmitBoxName).html(saveText);
                            $.toast({
                                heading: 'Error',
                                text: err.message,
                                icon: 'Error',
                                position: 'top-right'
                            });
                            console.error(err);
                        },
                    });
                }

            });

            //show add category modal
            $(btnShowAddCategories).on('click', (e) => {
                e.preventDefault();
                addCategoryModal.modal('show');
                $('.category-error').text('');

            });

            $('.create-category-form').on('submit', (event) => {
                event.preventDefault();
                event.stopPropagation();
                var category = $('#category').val();
                const saveUrl = $(btnSaveCategory).data('url');
                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    dataType: "JSON",
                    url: saveUrl,
                    data: {
                        category: category,
                    },
                    beforeSend: function() {
                        $(btnSaveCategory).html(savingHtml);
                    },
                    success: (response) => {
                        if (response.status == 'warning') {
                            $('.category-error').text(response.message);
                            $(btnSaveCategory).html(saveText);
                        } else {
                            $(btnSaveCategory).html(saveText);
                            $(addCategoryModal).on("hidden.bs.modal", function() {
                                $(this).removeData();
                            });
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                icon: 'Success',
                                position: 'top-right'
                            });
                            addCategoryModal.modal('hide');
                            getServices();
                        }
                    },
                    error: (err) => {
                        $(btnSaveCategory).html(saveText);
                        $.toast({
                            heading: 'Error',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        console.error(err);
                    },
                });

            });

            $(btnShowAddBranches).on('click', (e) => {
                e.preventDefault();
                addBranchesModal.modal('show');
            });

            btnShowAddWorkingHours.on('click', (e) => {
                e.preventDefault();
                addWorkingHoursModal.modal('show');
            });


            $(btnRemoveBranch).each(function(index, element) {
                // element == this
                let btn = this;

                $(btn).on('click', (e) => {
                    //e.preventDefault();
                    var removeURL = $(btn).data('url');
                    $.ajax({
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        url: removeURL,
                        data: {},
                        dataType: "JSON",
                        beforeSend: function() {
                            $(btn).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                        },
                        success: (response) => {
                            $(btn).html('<i class="fa fa-trash" aria-hidden="true"></i>');
                            let el = response.element;
                            setTimeout(() => {
                                $("." + el).remove();
                            }, 1000);
                            window.location.reload();
                        },
                        error: (err) => {
                            $(btn).html('<i class="fa fa-trash" aria-hidden="true"></i>');
<<<<<<< HEAD
                           // console.log(err);
=======
                            //TODO
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>