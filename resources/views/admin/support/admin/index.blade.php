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
                                <h4>Case Support</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Case Support</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    </ul>
                    <div class="tab-content">
                        <!-- Timeline Tab start -->
                        <div class="tab-pane fade show active" id="created_business" role="tabpanel">
                            <div class="pd-20">
                                <div class="mb-30">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">Support Case</h4>
                                    </div>
                                    <div class="pb-20">
                                        <table class="data-table table stripe hover nowrap" id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th class="table-plus">Case id</th>
                                                    <th class="datatable-nosort">Subject</th>
                                                    <th class="datatable-nosort">Case Type</th>
                                                    <th class="datatable-nosort">Case Status</th>
                                                    <th class="datatable-nosort">Case Priority</th>
                                                    <th>Updated At</th>
                                                    <th class="datatable-nosort">Action</th>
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
    </div>


    @include('layouts.partials.scripts')


    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>
    <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}"></script>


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
                ajax: "{{ route('admin.support.support - case.dataTable ') }}",
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'subject'
                    },
                    {
                        data: 'case_type.name'
                    },
                    {
                        data: 'case_status.name'
                    },
                    {
                        data: 'case_priority.name'
                    },
                    {
                        data: 'updated_at'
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
</body>

</html>