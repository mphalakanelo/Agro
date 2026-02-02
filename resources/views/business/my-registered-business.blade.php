<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Botswana Services</title>
    @include('layouts.partials.css-links')
</head>

<body>
    @include('layouts.partials.pre-loader')
    @include('layouts.partials.header')
    @include('layouts.partials.sidebar')

    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="title">
                                <h4>My Businesses</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    {{-- <li class="breadcrumb-item"><a href="index.html">Home</a></li> --}}
                                    <li class="breadcrumb-item active" aria-current="page">Active Businesses</li>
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

                @if(auth()->user()->verified != 1)
                @include('components._activateaccountbanner')
                @endif

                @if ($businesses >= 3)
                @include('business.components.message-for-business')
                @else
                <div class="row">
                    <div class="col-md-12 col-sm-12 text-left">
                        @if(auth()->user()->verified != 1)

                        @else
                        <button class="btn btn-outline-primary btnAddBusiness" type="button">
                            Add a new Business
                        </button>
                        @endif
                    </div>
                </div>
                @endif

                <div class="row clearfix mt-30 display-my-businesss" data-url="{{ route('business.getUsersRegisteredBusinesses') }}">
                </div>
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>
    @include('layouts.partials.scripts')

    @include('business.components.create-business-modal')
    @include('business.components._delete_business_modal')
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>

    <script src="vendors/scripts/core.js"></script>
    <script src="vendors/scripts/script.min.js"></script>
    <script src="vendors/scripts/process.js"></script>
    <script src="vendors/scripts/layout-settings.js"></script>

    <script>
        function getBusinesses() {
            var businessListDisplay = $('.display-my-businesss');
            const getURL = businessListDisplay.data('url');

            $.get(getURL, {})
                .done((data, textStatus, xhr) => {
                    businessListDisplay.empty();
                    businessListDisplay.append(data.htmlOutput)
                    //TODO
                })
                .fail((err) => {
                    console.error(err);
                });
        }
    </script>
    <script>
        $(document).ready(function() {
            $("[rel=tooltip]").tooltip({
                placement: 'top'
            });
        });
    </script>
    <script>
        $(function() {
            "use strict";

            getBusinesses();
            var businessName = $('#name');
            var btnAddBusiness = $('.btnAddBusiness');
            var btnSubmitCreateBusiness = $('.btnSubmitCreateBusiness');
            var createBusinessModal = $('#create-business-modal');

            var createBusinessForm = $('#basic-information-form');

            //hide the modal
            $('body').on('hidden.bs.modal', '.modal', function() {
                $(this).removeData('bs.modal');
            });

            $(btnAddBusiness).on('click', (e) => {
                e.preventDefault();
                createBusinessModal.modal('show');
            });

            $(businessName).on("change", function() {
                //var businessName = $('#name');
                setTimeout(() => {
                    let businessNameValue = businessName.val();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        url: "{{ route('business.checkBusinessNameExist') }}",
                        data: {
                            "name": businessNameValue,
                        },
                        type: 'POST',
                        datatype: 'json',
                        success: function(response) {
                            if (response.data == true) {
                                $(businessName).addClass('form-control-warning');
                                $(businessName).removeClass('form-control-success');
                                $('.business-name-error').text(response.message);
                                $(btnSubmitCreateBusiness).prop('disabled', true);
                            } else {
                                $(businessName).removeClass('form-control-warning');
                                $(businessName).addClass('form-control-success');
                                $('.business-name-error').text('');
                                $(btnSubmitCreateBusiness).prop('disabled', false);
                            }
                        },
                        error: function(err) {
                            //TODO

                        }
                    });
                }, 200);
            });
            $(createBusinessForm).on('submit', (e) => {
                e.preventDefault();

                var businessName = $('#name');
                var businessDescription = $('#description');

                $.ajax({
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: "{{ route('business.store') }}",
                    data: {
                        name: businessName.val(),
                        description: businessDescription.val()
                    },
                    dataType: "JSON",
                    beforeSend: function() {
                        $(btnSubmitCreateBusiness).text('Saving..');
                    },
                    success: (response) => {
                        $(btnSubmitCreateBusiness).text('Save');

                        //get all the validation errors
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

                            $(businessName).addClass('form-control-success');
                            $(businessDescription).addClass('form-control-success');

                            createBusinessModal.modal('hide');
                            businessName.val(''),
                                businessDescription.val('');
                            //createBusinessForm.reset();

                            getBusinesses();

                        }
                    },
                    error: (err) => {
                        console.error(err);
                        $(btnSubmitCreateBusiness).text('Save');
                    }
                });

            });

            $(document).on('click', '.btnDeleteBusiness', function(e) {
                e.preventDefault();
                e.stopPropagation();

                var deleteBusinessModal = $('#delete-business-modal');
                deleteBusinessModal.modal('show');
                var deleteUrl = $(this).attr('data-url');
                $('.delete-button').on('click', function(event) {
                    event.preventDefault();
                    setTimeout(() => {
                        $.ajax({
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            url: deleteUrl,
                            dataType: "JSON",
                            beforeSend: function() {
                                $('.delete-button').text('Deleting...');
                            },
                            success: function(response) {

                                deleteBusinessModal.modal('hide');
                                $('.delete-button').text('Delete');
                                getBusinesses();
                            },
                            error: function(err) {
                                //TODO
                                deleteBusinessModal.modal('hide');
                                $('.delete-button').text('Delete');
                            }
                        });
                    }, 200);
                });
            });
        });
    </script>

</body>

</html>