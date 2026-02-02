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
                                <h4>Category</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.category.index') }}">Category</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.category.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Create New Category</h4>

                        </div>
                    </div>
                    <form class="form" id="kyc_audit_form" action="#" method="POST">
                        @csrf
                        <table class="table table-striped table-bordered table-hover table-checkable" id="policy_table">
                            <thead>
                                <tr>
                                    <th>Customer Name:</th>
                                    <td>Marjorie Murwira</td>
                                </tr>
                                <tr>
                                    <th>Omang Front: <br>Omang: <br>Expiry: - </th>
                                    <td>Not Uploaded</td>
                                </tr>
                                <tr>
                                    <th>Omang Back: <br>Omang: <br>Expiry: -</th>
                                    <td>Not Uploaded</td>
                                </tr>
                                <tr>
                                    <th>Passport: <br>Passport Number: 38166201A38<br>Passport Issueing Country: -- <br>Expiry: -</th>
                                    <td>Not Uploaded</td>
                                </tr>
                                <tr>
                                    <th>Drivers License <br>Expiry: -</th>
                                    <td>Not Uploaded</td>
                                </tr>

                                <tr>
                                    <th>Proof Of Residence:</th>
                                    <td>Not Uploaded</td>
                                </tr>
                                <tr>
                                    <th>Proof Of Income:</th>
                                    <td>Not Uploaded</td>
                                </tr>
                                <tr>
                                    <th>Compliance:</th>
                                    <td style="color:green">Pending</td>

                                </tr>
                                <tr>
                                    <th>Document Uploaded On:</th>
                                    <td>2021-06-11 13:54:39</td>
                                </tr>
                                <tr>
                                    <th>Document Updated On:</th>
                                    <td>2021-06-11 13:54:39</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <!--                                    <select class="form-control kt_selectpicker"
                                            title="Please choose status"
                                            name="status">
                                        <option value="Approve" >Approved</option>
                                        <option value="Unapprove" >Unapproved</option>
                                    </select>-->
                                        <span>Unchecked</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Remark:</th>
                                    <td>
                                        <textarea class="form-control" name="remark" placeholder="Please mention remark if any"></textarea>
                                    </td>
                                </tr>
                            </thead>
                        </table>
                    </form>
                </div>

            </div>
            @include('layouts.partials.footer')
        </div>

    </div>


    @include('layouts.partials.scripts')
    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>



    <script>
        $(document).ready(function() {

            var switchElement = document.querySelector('.switch-btn');
            var init = new Switchery(switchElement);
        });
    </script>
</body>

</html>