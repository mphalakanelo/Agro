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
                                <h4>Client KYC</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Index</li>
                                </ol>
                            </nav>
                        </div>
                        <!-- To do permissions for kyc -->

                    </div>
                </div>
                <!-- Simple Datatable start -->
                <div class="card-box mb-30">
                    <div class="pd-20">
                        <h4 class="text-blue h4">Client KYC</h4>
                        <p class="mb-0">Only Admin and Agents <a class="text-primary" href="" target="_blank">can perform this task</a></p>
                    </div>
                    <div class="pb-20">
                        <table class="data-table table stripe hover nowrap" id="dataTable">
                            <thead>
                                <tr>
                                    <th class="table-plus">#</th>
                                    <th class="datatable-nosort">Client Name</th>
                                    <th class="datatable-nosort">Omang Number</th>
                                    <th class="datatable-nosort">Passport Number</th>
                                    <th class="datatable-nosort">Omang</th>
                                    <th class="datatable-nosort">Passport</th>
                                    <th class="datatable-nosort">Compliance</th>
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
</body>

</html>