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
                                <h4>Government Service</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Index</li>
                                </ol>
                            </nav>
                        </div>
                        @can('create-location')
                        <div class="col-md-12 col-sm-12 text-right">
                            <a class="btn btn-primary" href="{{ route('admin.government_services.addDetails') }}" role="button">
                                Add a Service
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>


                <!-- Simple Datatable start -->
                <div class="card-box mb-30">
                    <div class="pd-20">
                        <h4 class="text-blue h4">Service List</h4>
                        <p class="mb-0">Only Admin <a class="text-primary" href="" target="_blank">can perform this task</a></p>
                    </div>
                    <div class="pb-20">
                        <table class="data-table table stripe hover nowrap" id="dataTable">
                            <thead>
                                <tr>
                                    <th class="table-plus">#</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Created At</th>
                                    <th class="datatable-nosort">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>

    @include('layouts.partials.scripts')

    @include('admin.governmentservices.components.create-ministry-modal')
    @include('admin.governmentservices.components._delete_ministry_modal')
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>

    <!-- Modal -->
    @can('delete-location')
    <div class="modal fade" id="delete-modal" tabindex="-1" role="dialog" aria-labelledby="delete-location-modal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h4>Are You Sure Want To Delete ?</h4>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary delete-button">Save</button>
                </div>
            </div>
        </div>
    </div>
    @endcan



    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>
    <script>
        $(document).ready(function() {
            var token = '{{ csrf_token() }}';
            $(function() {
                $('body').on('hidden.bs.modal', '.modal', function() {
                    $(this).removeData('bs.modal');
                });

            });

            $('.data-table').DataTable({
                scrollCollapse: true,
                autoWidth: false,
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.government_services.dataTable ') }}",
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'user_id'
                    },
                    {
                        data: 'created_at'
                    },
                    {
                        data: 'actions'
                    }
                ],
                columnDefs: [{
                    targets: "datatable-nosort",
                    orderable: false,
                }],
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                "language": {
                    "info": "_START_-_END_ of _TOTAL_ entries",
                    searchPlaceholder: "Search",
                    paginate: {
                        next: '<i class="ion-chevron-right"></i>',
                        previous: '<i class="ion-chevron-left"></i>'
                    }
                },
                error: function(err) {
                    //TODO
                },
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            "use strict";

            var token = '{{ csrf_token() }}';
            $(function() {
                $('body').on('hidden.bs.modal', '.modal', function() {
                    $(this).removeData('bs.modal');
                });

            });
            $(document).on('click', '.confirm-delete', function(e) {
                e.preventDefault();

                $('#delete-modal').modal('show');
                //TODO
            });

            //handle when user clicks delete on Modal
            $('.delete-button').on('click', function(event) {

                var deleteUrl = $('.confirm-delete').attr('data-url');
                //TODO

                event.preventDefault();
                $.ajax({
                    type: "DELETE",
                    url: deleteUrl,
                    data: {
                        '_token': token
                    },
                    dataType: "JSON",
                    beforeSend: function() {
                        $('.delete-button').text('Deleting...');
                    },
                    success: function(response) {
                        //TODO
                        $('#delete-modal').modal('hide');
                        $('.data-table').DataTable().ajax.reload();
                        $.toast({
                            heading: 'Success',
                            text: 'Ministry deleted.',
                            showHideTransition: 'slide',
                            icon: 'success'
                        });
                        $('.delete-button').text('Delete');
                    },
                    error: function(err) {
                        //TODO
                        $('#delete-modal').modal('hide');
                        $('.delete-button').text('Delete');
                        $.toast({
                            heading: 'Error',
                            text: 'Couldnt delete ministry, please try again.',
                            howHideTransition: 'slide',
                            icon: 'error'
                        });
                    }
                });


            });

        });
    </script>

    <script>
        $(function() {
            "use strict";

            var ministryName = $('#name');
            var ministryDescription = $('#description');
            var btnAddMinistry = $('.btnAddMinistry');
            var btnSubmitCreateMinistry = $('.btnSubmitCreateMinistry');
            var createMinistryModal = $('#create-ministry-modal');
            var createMinistryForm = $('#basic-information-form');

            //hide the modal
            $('body').on('hidden.bs.modal', '.modal', function() {
                $(this).removeData('bs.modal');
            });

            $(btnAddMinistry).on('click', (e) => {
                e.preventDefault();
                createMinistryModal.modal('show');

            });

            $(ministryName).on("change", function() {
                //var businessName = $('#name');
                setTimeout(() => {
                    let ministryNameValue = ministryName.val();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        url: "{{ route('admin.government_services.checkMinistryNameExist ') }}",
                        data: {
                            "name": ministryNameValue,
                        },
                        type: 'POST',
                        datatype: 'json',
                        success: function(response) {
                            //TODO
                            if (response.data == true) {
                                $(ministryName).addClass('form-control-warning');
                                $(ministryName).removeClass('form-control-success');
                                $('.business-name-error').text(response.message);
                                $(btnSubmitCreateMinistry).prop('disabled', true);
                            } else {
                                $(ministryName).removeClass('form-control-warning');
                                $(ministryName).addClass('form-control-success');
                                $('.business-name-error').text('');
                                $(btnSubmitCreateMinistry).prop('disabled', false);
                            }
                        },
                        error: function(err) {
                            //TODO
                        }
                    });
                }, 200);
            });

            $(createMinistryForm).on('submit', (e) => {
                e.preventDefault();
                //TODO
                var ministryName = $('#name').val();
                var ministryDescription = $('#description').val();
                //TODO
                $.ajax({
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: "{{ route('admin.government_services.store') }}",
                    data: {
                        name: ministryName,
                        description: ministryDescription
                    },

                    dataType: "JSON",
                    beforeSend: function() {
                        $(btnSubmitCreateMinistry).text('Saving..');
                    },
                    success: (response) => {
                        $(btnSubmitCreateMinistry).text('Save');
                        $.toast({
                            heading: 'Success',
                            text: 'Ministry created.',
                            showHideTransition: 'slide',
                            icon: 'success'

                        });

                        $('.data-table').DataTable().ajax.reload();
                        //TODO
                        //get all the validation errors
                        if (response.errorBag) {

                            //check if each field has an error
                            if (response.errorBag.name) {
                                $('.business-name-error').text(response.errorBag.name);
                                $(ministryName).addClass('form-control-warning');
                            }

                            if (response.errorBag.description) {
                                $('.business-description-error').text(response.errorBag.description);
                                $(ministryDescription).addClass('form-control-warning');
                            }

                        } else {

                            $('.business-name-error').text('');
                            $('.business-description-error').text('');

                            $(ministryName).addClass('form-control-success');
                            $(ministryDescription).addClass('form-control-success');

                            createMinistryModal.modal('hide');
                            //ministryName.val(''),
                            //ministryDescription.val('');

                            //getBusinesses();

                        }
                    },
                    error: (err) => {
                        $(btnSubmitCreateMinistry).text('Save');
                        $.toast({
                            heading: 'Error',
                            text: 'Something went wrong, please try again.',
                            howHideTransition: 'slide',
                            icon: 'error'
                        });
                        //TODO
                    }
                });

            });
        });
    </script>
</body>

</html>