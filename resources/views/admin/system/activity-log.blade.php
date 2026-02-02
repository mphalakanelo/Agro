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
                                <h4>Application Logs</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Index</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">

                        </div>
                    </div>
                </div>
                <!-- Simple Datatable start -->
                <div class="card-box mb-30">
                    <div class="pd-20">
                        <h4 class="text-blue h4">Acivity Logs</h4>
                        <p class="mb-0">Only Admin <a class="text-primary" href="" target="_blank">can perform this task</a></p>
                    </div>
                    <div class="pb-20">
                        <table class="data-table table stripe hover nowrap" id="dataTable">
                            <thead>
                                <tr>
                                    <th class="table-plus">#</th>
                                    <th>Log Name</th>
                                    <th>Description</th>
                                    <th>Activity On</th>
                                    <th>Activity By</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($activityLogs as $log)
                                <tr>
                                    <td>{{ $log->id }}</td>
                                    <td>{{ $log->log_name }}</td>
                                    <td>{{ $log->description }}</td>
                                    <td>{{ $log->subject_type }}</td>
                                    <td>{{ $log->causer_id }}</td>
                                    <td>{{ $log->created_at }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>

    @include('layouts.partials.scripts')

    <script>
        $(document).ready(function() {
            /* $('.data-table').DataTable({
                 scrollCollapse: true,
                 autoWidth: false,
                 responsive: true,
                 processing: true,
                 serverSide: true,
                 ajax: '{{ route('admin.logs.dataTables') }}',
                 columns: [
                 { data : 'id' },
                 { data : 'log_name'},
                 { data : 'description'},
                 { data: 'created_at'},
                 ],
                 columnDefs: [{
                     targets: "datatable-nosort",
                     orderable: false,
                 }],
                 "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                 "language": {
                     "info": "_START_-_END_ of _TOTAL_ entries",
                     searchPlaceholder: "Search",
                     paginate: {
                         next: '<i class="ion-chevron-right"></i>',
                         previous: '<i class="ion-chevron-left"></i>'
                     }
                 },
                 error : (err) =>{
                     console.error(err);
                 },
                 success: (response) =>{
                     
                 },
             });*/
        });
    </script>
</body>

</html>