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
                                <h4>Permissions</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Permissions</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Assign To Role</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.permission.index') }}" role="button">
                                Back
                            </a>

                        </div>
                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Assign Roles to this Permission</h4>
                        </div>
                    </div>
                    <form class="form" action="{{ route('admin.permission.permissionAssignedToRole',$permission->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="permission">Permission</label>
                            <input type="text" class="form-control permission" value="{{ strtoupper($permission->name) }}" name="permission" id="permission" aria-describedby="helpId">
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>
                        <div class="form-group">
                            <label for="role">Assign To Roles <span class="text text-info"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Click Box To Select</span></label>
                            <select class="custom-select2 form-control" multiple="multiple" style="width:100%" name="roles[]" id="role">
                                @foreach ($roles as $role)
                                <option value="{{$role->id}}" {{ in_array($role->id,$assignedRoles) ? 'selected' : "" }}>{{$role->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-outline-primary">Save</button>
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                        </div>
                    </form>
                </div>

            </div>
            @include('layouts.partials.footer')
        </div>

    </div>
    @include('layouts.partials.scripts')
    <script>
        $(document).ready(function() {

            $('.permission').prop('disabled', 'disabled');
        });
    </script>
</body>

</html>