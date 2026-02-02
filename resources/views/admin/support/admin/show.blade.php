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

    {{-- select 2 --}}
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
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="">Support Case Details</a></li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.support.support-case.index') }}" role="button">
                                Back
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Default Basic Card Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Support Case Details</h4>
                        </div>
                    </div>
                    <div class="row p-2">
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-12 m-2">
                                    <label for="name">Subject</label>
                                    <p>{{$supportCase->subject}}</p>
                                </div>
                                <hr>
                                <div class="col-sm-12 m-2">
                                    <label for="name">Case ID</label>
                                    <p>{{$supportCase->id}}</p>
                                </div>
                                <hr>
                                <div class="col-sm-12 m-2">
                                    <label for="name">Client Names</label>
                                    <p>{{ isset($supportCase->user->profile->firstname) ? $supportCase->user->profile->firstname : 'n/a'  }} {{ isset($supportCase->user->profile->lastname) ? $supportCase->user->profile->lastname : 'n/a'  }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-12 m-2">
                                    <label for="name">Created At</label>
                                    <p>{{$supportCase->created_at}}</p>
                                </div>
                                <hr>
                                <div class="col-sm-12 m-2">
                                    <label for="name">Case Status</label>
                                    <p>{{isset($supportCase->caseStatus) ? $supportCase->caseStatus->name : 'Not Assigned' }} </p>
                                </div>
                                <hr>
                                <div class="col-sm-12 m-2">
                                    <label for="name">Case Type</label>
                                    <p>{{$supportCase->caseType->name}}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Default Basic Card Start -->
            <form class="form" action="{{ route('admin.support.support-case.update',$supportCase->id) }}">
                @csrf

                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Assign Case</h4>
                        </div>
                    </div>
                    <div class="row p-2">
                        <div class="col-sm-6">
                            <label for="name">Case Priority</label>
                            <select class="select form-control category" id="case_priority_id" name="case_priority_id" style="width:75% !important;">
                                @foreach($casePriorities as $priority)
                                <option value="{{ $priority->id }}">{{ $priority->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('case_priority_id'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('case_priority_id') }}</span>
                            </span>
                            @endif


                        </div>
                        <div class="col-sm-6">

                            <label for="name">Case Status</label>
                            <select class="select form-control category" id="case_status_id" name="case_status_id" style="width:75% !important;">
                                @foreach($caseStatuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('case_status_id'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('case_status_id') }}</span>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="name">Select Agent To assign Case</label>
                            <select class="select form-control category" id="agent_id" name="agent_id" style="width:75% !important;">
                                @foreach($agents as $user)
                                <option value="{{ $user->id  }}">{{ $user->profile->lastname}} {{ $user->profile->firstname}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('user_id'))
                            <span class="help-block">
                                <span class="text text-danger">{{ $errors->first('user_id') }}</span>
                            </span>
                            @endif
                            </select>
                        </div>
                    </div>

                </div>
                <!-- Default Basic Card Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <button type="submit" id="btnsubmit" class="btn btn-outline-primary">Submit</button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
    </div>
    @include('layouts.partials.scripts')
</body>

</html>