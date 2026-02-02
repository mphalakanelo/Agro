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

    <link rel="stylesheet" type="text/css" href="{{ asset('template/src/plugins/jquery-asColorPicker/dist/css/asColorPicker.css') }}">
    <!-- style to create vertical line -->
    <style>
        @media screen and (min-width: 0px) and (max-width: 580px) {
            .vertical {
                display: none;
            }

            /* hide it on small screens */
        }

        .vertical {
            border-left: 1px solid black;
            height: 200px;
            margin-left: 5%;
            margin-right: 5%;
            left: 50%;
        }
    </style>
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
                                <h4>Case </h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('user-support.index') }}">Case</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Index</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right status" data-messages="{{ route('user-support.status', $supportCase->id) }}">

                        </div>

                    </div>
                </div>
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <form class="form">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Case Details</h4>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-5">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <h6>Subject : </h6>
                                        <p>{{$supportCase->subject}}</p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12">
                                        <h6>Case Number</h6>
                                        <p>{{$supportCase->case_type_id}}</p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12">
                                        <h6>Case Type</h6>
                                        <p>{{$supportCase->caseType->name}}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="vertical"></div>

                            <div class="col-sm-5">

                                <div class="row">
                                    <div class="col-sm-12">
                                        <h6>Case Status</h6>
                                        {{-- <p>{{$supportCase->caseStatus->name}}</p>--}}
                                        <p>{{isset($supportCase->caseStatus) ? $supportCase->caseStatus->name : 'Not Assigned' }} </p>

                                    </div>
                                    <div class="col-sm-12">
                                        <h6>Created At</h6>
                                        <p>{{$supportCase->created_at}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            <div class="display-messages" data-messages="{{ route('user-support.get-messages', base64_encode($supportCase->id)) }}">

            </div>

            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Send Response</h4>
                    </div>
                </div>


                <form class="_form" id="_form">
                    @csrf
                    <div class="row">
                        <div class="col-sm-12">
                            <h6 class="text-blue"></h6>
                            <div class="form-group">
                                <textarea class="form-control" type="text" id="content" name="content"></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <button type="submit" id="btnSend" class="btn btn-outline-primary" value="{{ route('user-support.send-message', base64_encode($supportCase->id) ) }}">Send</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        @include('layouts.partials.footer')
    </div>

    </div>

    @include('layouts.partials.scripts')

    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}"></script>


    <script src="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>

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
                //TODO
                });
        }
    </script>

    <script>
        function status() {
            var statusDisplay = $('.status');
            var getURL = statusDisplay.data('messages');

            //TODO

            $.get(getURL)
                .done((data, textStatus, xhr) => {
                    statusDisplay.empty();
                    statusDisplay.append(data.htmlOutput)
                })
                .fail((err) => {
                    //TODO
                });
        }
    </script>

    <script>
        $(function() {
            getMessages();

            "use strict";
            //html
            var savingHtml = 'Sending..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var saveText = 'Send';
            //buttons
            var btnSend = $('#btnSend');



            btnSend.on('click', (e) => {

                var messageDisplay = $('#_messages');
                var getURL = messageDisplay.val();

                //TODO

                e.preventDefault();
                //TODO
                var content = $('#content');
                var postURL = btnSend.val()
                //TODO

                var formData = {
                    content: content.val(),
                };

                //TODO

                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    data: formData,
                    beforeSend: function() {
                        btnSend.html(savingHtml);
                    },

                    success: (response) => {
                        //TODO
                        btnSend.html(saveText);
                        $('#content').val('');
                        $.toast({
                            heading: 'Successfully sent a message',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });
                        getMessages();
                    },
                    error: (err) => {
                        btnSend.html(saveText);
                        $.toast({
                            heading: 'Couldnt send a message',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        //TODO
                    },
                })
            });
        });
    </script>

    <script>
        $(function() {
            status();
            "use strict";
            //html
            var savingHtml = 'Resolving..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            var reopen = 'Reopen';
            var resolve = 'Resolve';
            //buttons
            var resolveBtn = $('#resolveBtn');

            $(document).on('click', '#resolveBtn', (e) => {

                e.preventDefault();
                //TODO

                var postURL = $('#resolveBtn').val()
                //TODO


                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: postURL,
                    dataType: "JSON",
                    beforeSend: function() {
                        resolveBtn.html(savingHtml);
                    },

                    success: (response) => {
                        //TODO
                        resolveBtn.html(reopen);
                        $.toast({
                            heading: response.message,
                            text: response.message,
                            icon: 'success',
                            position: 'top-right'
                        });
                        status();
                    },
                    error: (err) => {
                        resolveBtn.html(reopen);
                        $.toast({
                            heading: 'Couldnt resolve the case',
                            text: err.message,
                            icon: 'Error',
                            position: 'top-right'
                        });
                        //TODO
                    },
                })
            });

        });
    </script>
</body>

</html>