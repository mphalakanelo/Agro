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
                        <div class="col-md-6 col-sm-12">
                            <div class="title">
                                <h4>My Businesses</h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    {{-- <li class="breadcrumb-item"><a href="index.html">Home</a></li> --}}
                                    <li class="breadcrumb-item active" aria-current="page">Active Businesses</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-md-6 col-sm-12 text-right">
                            <a class="btn btn-secondary" href="{{ route('business.registeredBusinesses') }}" role="button">
                                <i class="fa fa-home" aria-hidden="true"></i> Home
                            </a>
                        </div>
                    </div>
                </div>
                <!--
                    BEFORE RUNNING:
                    ---------------
                    1. If not already done, enable the Google Sheets API
                    and check the quota for your project at
                    https://console.developers.google.com/apis/api/sheets
                    2. Get access keys for your application. See
                    https://developers.google.com/api-client-library/javascript/start/start-js#get-access-keys-for-your-application
                    3. For additional information on authentication, see
                    https://developers.google.com/sheets/api/quickstart/js#step_2_set_up_the_sample
                -->
                <script>
                    function makeApiCall() {
                        var params = {
                            // The ID of the spreadsheet to retrieve data from.
                            spreadsheetId: '11-smcWXy_CZEIB87Rbu4SASA2YG3I8jBvSytRu47C8s', // TODO: Update placeholder value.

                            // The A1 notation of the values to retrieve.
                            range: 'Sheet1', // TODO: Update placeholder value.

                            // How values should be represented in the output.
                            // The default render option is ValueRenderOption.FORMATTED_VALUE.
                            //valueRenderOption: '',  // TODO: Update placeholder value.

                            // How dates, times, and durations should be represented in the output.
                            // This is ignored if value_render_option is
                            // FORMATTED_VALUE.
                            // The default dateTime render option is [DateTimeRenderOption.SERIAL_NUMBER].
                            // dateTimeRenderOption: '',  // TODO: Update placeholder value.
                        };

                        var request = gapi.client.sheets.spreadsheets.values.get(params);
                        request.then(function(response) {
                            // TODO: Change code below to process the `response` object:
                            //TODO
                            populateSheet(response.result);

                        }, function(reason) {
                            console.error('error: ' + reason.result.error.message);
                        });
                    }

                    function initClient() {
                        var API_KEY = 'AIzaSyDt-UilIx8VNnlgVEsoDvzWKq3thXE7d5k'; // TODO: Update placeholder with desired API key.

                        var CLIENT_ID = '819298645428-itd1od3f5ge8u390gb0v9ooia0eag866.apps.googleusercontent.com'; // TODO: Update placeholder with desired client ID.

                        // TODO: Authorize using one of the following scopes:
                        //   'https://www.googleapis.com/auth/drive'
                        //   'https://www.googleapis.com/auth/drive.file'
                        //   'https://www.googleapis.com/auth/drive.readonly'
                        //   'https://www.googleapis.com/auth/spreadsheets'
                        //   'https://www.googleapis.com/auth/spreadsheets.readonly'
                        var SCOPE = 'https://www.googleapis.com/auth/spreadsheets.readonly';

                        gapi.client.init({
                            'apiKey': API_KEY,
                            'clientId': CLIENT_ID,
                            'scope': SCOPE,
                            'discoveryDocs': ['https://sheets.googleapis.com/$discovery/rest?version=v4'],
                        }).then(function() {
                            gapi.auth2.getAuthInstance().isSignedIn.listen(updateSignInStatus);
                            updateSignInStatus(gapi.auth2.getAuthInstance().isSignedIn.get());
                        });
                    }

                    function handleClientLoad() {
                        gapi.load('client:auth2', initClient);
                    }

                    function updateSignInStatus(isSignedIn) {
                        if (isSignedIn) {
                            makeApiCall();
                        }
                    }

                    function populateSheet(result) {
                        for (var row = 0; row < 9; row++) {
                            for (var col = 0; col < 9; col++) {
                                document.getElementById(row + ":" + col).value = result.values[row][col];
                            }
                        }
                    }

                    function handleSignInClick(event) {
                        gapi.auth2.getAuthInstance().signIn();
                    }

                    function handleSignOutClick(event) {
                        gapi.auth2.getAuthInstance().signOut();
                    }
                </script>
                <script async defer src="https://apis.google.com/js/api.js" onload="this.onload=function(){};handleClientLoad()" onreadystatechange="if (this.readyState === 'complete') this.onload()">
                </script>

                <button class="btn btn-secondary" id="signin-button" onclick="handleSignInClick()">Sign in</button>
                <button class="btn btn-danger" id="signout-button" onclick="handleSignOutClick()">Sign out</button>


                <div class="pd-20">
                    <h4 class="text-blue h4">Google Sheets Leads</h4>

                </div>
                <div class="pb-20">
                    <table class="" style="width: 100%;border:1px solid #ccc">

                        <thead>
                            <tr>
                                <th class="datatable-nosort">CREATED AT</th>
                                <th class="datatable-nosort">BUSINESS </th>
                                <th class="datatable-nosort">CATEGORY</th>
                                <th class="datatable-nosort">LOCATION</th>
                                <th class="datatable-nosort">EMAIL</th>
                                <th class="datatable-nosort">MERCHANT FIRSTNAME</th>
                                <th class="datatable-nosort">MERCHANT SURNAME</th>
                                <th class="datatable-nosort">MERCHANT POSITION</th>
                                <th class="datatable-nosort">MERCHANT CELLPHONE</th>
                                <th class="datatable-nosort">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>

                            @for($row = 0; $row < 9; $row++) <tr>
                                <form class="form" id="sheetsform" action="{{ route('saveFromGoogleSheets') }}" method="POST">
                                    @csrf
                                    @for($col = 0; $col < 9; $col++) @if($col==0) <td>
                                        <?php
                                        echo "<input id='$row:$col'>";
                                        ?>
                                        </td>
                                        @elseif($col == 1)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        @elseif($col == 2)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        @elseif($col == 3)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        @elseif($col == 4)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        @elseif($col == 5)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        @elseif($col == 6)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        @elseif($col == 7)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        @elseif($col == 8)
                                        <td>
                                            <?php
                                            echo "<input id='$row:$col'>";
                                            ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-primary" type="submit" id="btnsubmit">Save</button>
                                        </td>
                                        @endif
                                        @endfor


                                </form>
                                </tr>
                                @endfor
                        </tbody>
                    </table>
                    @include('layouts.partials.scripts')

                    <script src="{{ asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>

                    <script src="vendors/scripts/core.js"></script>
                    <script src="vendors/scripts/script.min.js"></script>
                    <script src="vendors/scripts/process.js"></script>
                    <script src="vendors/scripts/layout-settings.js"></script>

</body>

</html>