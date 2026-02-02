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
                                    <li class="breadcrumb-item"><a href="">Case Details</a></li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('admin.support.agent.index') }}" role="button">
                                Back
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Default Basic Card Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Case Details</h4>
                        </div>
                    </div>
                    <div class="row p-2">
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col-sm-12 m-2">
                                    <label for="name">Subject</label>
                                    <p>{{$supportCase->subject}}</p>

                                </div>
                                <hr>
                                <div class="col-sm-12 m-2">
                                    <label for="name">Case Id</label>
                                    <p>{{$supportCase->id}}</p>
                                </div>
                                <hr>
                                <div class="col-sm-12 m-2">
                                    <label for="name">Client Names</label>
                                    <p>{{isset($supportCase->user->profile->firstname) ? $supportCase->user->profile->lastname: 'Not Assigned' }} {{isset($supportCase->user->profile->lastname) ? $supportCase->user->profile->lastname: 'Not Assigned' }} </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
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
                                    <label for="name">Case Priority</label>
                                    <p>{{isset($supportCase->casePriority) ? $supportCase->casePriority->name : 'Not Assigned' }} </p>

                                </div>

                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col-sm-12 m-2">

                                    <label for="name">Case Type</label>
                                    <p>{{isset($supportCase->caseType) ? $supportCase->caseType->name : 'Not Assigned' }} </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- @include('layouts.loaders.spinner')--}}
            {{-- @include('layouts.loaders.loader-sm')--}}

            <div class="display-messages" data-messages="{{ route('admin.support.agent.get-messages', $supportCase->id) }}"></div>

            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Send Back Response</h4>
                    </div>
                </div>
                <form class="response_form" data-url="{{ route('admin.support.agent.sendMessage',$supportCase->id) }}">
                    @csrf

                    <div class="row">

                        <div class="col-sm-12">
                            <div class="form-group">
                                <textarea class="form-control content" type="content" name="content" id="content"></textarea>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-outline-primary" id="btnSendResponse" value="{{ route('admin.support.agent.sendMessage',$supportCase->id ) }}">Reply</button>
                                </div>
                            </div>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
    </div>
    <div>
        @include('layouts.partials.footer')
    </div>
    @include('layouts.partials.scripts')

    <!-- switchery js -->
    <script src="{{  asset('template/src/plugins/switchery/switchery.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>

    <script>
        function getMessages() {
            var messageDisplay = $('.display-messages');
            var getURL = messageDisplay.data('messages');

            //TODO

            $.get(getURL)
                .done((data, textStatus, xhr) => {
                    messageDisplay.empty();
                    //TODO
                    messageDisplay.append(data.htmlOutput)
                })
                .fail((err) => {
                    console.error(err);
                });
        }
    </script>
    <script>
        $(function() {
            getMessages();

            'use strict';
            //buttons
            var btnSendResponse = $('#btnSendResponse');
            //forms
            var responseForm = $('.response_form');
            var messageDisplay = $('#_messages');
            var getURL = messageDisplay.val();


            //send response
            btnSendResponse.on('click', (e) => {

                var messageDisplay = $('#_messages');
                var getURL = messageDisplay.val();
                //TODO

                e.preventDefault();
                //TODO
                var content = $('#content');
                var postURL = responseForm.data('url');
                //TODO

                var formData = {
                    content: content.val(),

                };
                //TODO

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    data: formData,
                    type: 'POST',
                    datatype: 'json',

                    success: function(response) {
                        //TODO
                        $('#content').val('');
                        $.toast({
                            heading: 'Message sent successfully',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right',
                        });
                        getMessages();
                    },

                    error: function(err) {
                       //TODO
                        $.toast({
                            heading: 'Warning',
                            text: 'Please try another time.',
                            icon: 'Error',
                            position: 'top-right'
                        });
                    }
                });

            });
        });
    </script>
</body>

</html>