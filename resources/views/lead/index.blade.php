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
                @include('layouts.partials.flash-message')
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="title">
                                <h4>Leads</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Index</li>
                                </ol>
                            </nav>
                        </div>
                        @can('create-lead')
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-primary" href="{{  route('agents.lead.create') }}" role="button">
                                Create Lead
                            </a>
                        </div>
                        @endcan

                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12 col-lg-8 col-md-8 col-sm-12 mb-30">
                        <div class="card-box height-100-p overflow-hidden">
                            <div class="profile-tab height-100-p">
                                <div class="tab height-100-p">
                                    <ul class="nav nav-tabs customtab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab" href="#security" role="tab">Created Leads</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <!-- Timeline Tab start -->
                                        <div class="tab-pane fade show active" id="leads" role="tabpanel">
                                            <div class="pd-20">
                                                <div class="profile-setting">
                                                    <div class="card-box mb-30">
                                                        <div class="pd-20">
                                                            <h4 class="text-blue h4">Lead</h4>

                                                        </div>
                                                        <div class="pb-20">
                                                            <table class="data-table table stripe hover nowrap" id="dataTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="table-plus">#</th>
                                                                        <th class="datatable-nosort">Name</th>
                                                                        <th class="datatable-nosort">Email</th>
                                                                        <th class="datatable-nosort">Business Name</th>
                                                                        <th class="datatable-nosort">Cell Number</th>
                                                                        <th class="datatable-nosort">Location</th>
                                                                        <th>Created At</th>
                                                                        <th class="datatable-nosort">Action</th>
                                                                    </tr>
                                                                </thead>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Timeline Tab End -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.partials.footer')
    </div>
    </div>


    @include('layouts.partials.scripts')


    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}"></script>
    <!-- Modal -->
    @can('delete-lead')
    <div class="modal fade" id="delete-modal" tabindex="-1" role="dialog" aria-labelledby="delete-category-modal" aria-hidden="true">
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
                ajax: '{{ route('
                agents.lead.dataTable ') }}',
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'firstname'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'businessname'
                    },
                    {
                        data: 'cellnumber'
                    },
                    {
                        data: 'location'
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


            $(document).on('click', '.confirm-delete', function(e) {
                e.preventDefault();

                $('#delete-modal').modal('show');
                var deleteUrl = $(this).attr('data-url');
                //TODO

                //handle when user clicks delete on Modal
                $('.delete-button').on('click', function(event) {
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
                            $('.delete-button').text('Delete');
                        },
                        error: function(err) {
                            //TODO
                            $('#delete-modal').modal('hide');
                            $('.delete-button').text('Delete');
                        }
                    });


                });

            });
        });
    </script>
</body>

</html>