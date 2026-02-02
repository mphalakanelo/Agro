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
                        <div class="col-md-12 col-sm-12">
                            <div class="title">
                                <h4>Registered Businesses</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">All Businesses</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12 col-lg-8 col-md-8 col-sm-12 mb-30">
                        <div class="card-box height-100-p overflow-hidden">
                            <div class="profile-tab height-100-p">
                                <div class="tab height-100-p">
                                    <ul class="nav nav-tabs customtab" role="tablist">
                                        @can('create-business')
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab" href="#created_business" role="tab">My Created Business</a>
                                        </li>
                                        @endcan
                                        @can('create-lead')
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab" href="#created_leads" role="tab">Created Leads</a>
                                        </li>
                                        @endcan
                                    </ul>
                                    <div class="tab-content">
                                        <!-- Timeline Tab start -->
                                        <div class="tab-pane fade show active" id="created_business" role="tabpanel">
                                            <div class="pd-20">
                                                <div class="mb-30">
                                                    <div class="pd-20">
                                                        <h4 class="text-blue h4">Created Business</h4>
                                                        <p class="mb-0">Agents <a class="text-primary" href="" target="_blank">can perform this task</a></p>
                                                    </div>
                                                    <div class="pb-20">
                                                        <table class="business-data-table table stripe hover nowrap" id="dataTable" data-url="{{ route('admin.businessDataTable')}}">
                                                            <thead>
                                                                <tr>
                                                                    <th class="table-plus">#</th>
                                                                    <th>Business Name</th>
                                                                    <th class="datatable-nosort">Client Names</th>
                                                                    <th class="datatable-nosort">Agent Name</th>
                                                                    <th class="datatable-nosort">Created At</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                        </table>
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
   
    @include('layouts.partials.scripts')

    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}"></script>
    <!-- Modal -->

    <script>
        $(document).ready(function() {


            $('.business-data-table').DataTable({
                scrollCollapse: true,
                autoWidth: false,
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.businessDataTable ') }}",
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
                        data: 'assigned_agent_id'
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
                            $('#delete-modal').modal('hide');
                            $('.data-table').DataTable().ajax.reload();
                            $('.delete-button').text('Delete');

                            $.toast({
                                heading: 'Success',
                                text: 'Business has been deleted.',
                                icon: 'success',
                                position: 'top-right',
                            });
                            //TODO
                        },
                        error: function(err) {
                            $('#delete-modal').modal('hide');
                            $('.delete-button').text('Delete');

                            $.toast({
                                heading: 'Error',
                                text: 'Something went wrong, Business could not be deleted.',
                                icon: 'Error',
                                position: 'top-right',
                            });
                            //TODO
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>