<!DOCTYPE html>
<html lang="en">

<head>
    @include('website.partials.head')
    <style>
        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
    </style>

    <link rel="stylesheet" type="text/css" href="{{ asset('botswanaservices/css/landingpage.css') }}">
</head>

<body style="padding-top: 72px;">
    @include('website.partials.header')
    <section class="hero py-6 py-lg-2 text-white dark-overlay">
        <div class="container overlay-content">
            <!-- Breadcrumbs -->
            <ol class="breadcrumb text-white justify-content-center no-border mb-0">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Ministries</li>
            </ol>
            <h1 class="hero-heading">How can we help you today?</h1>
        </div>
    </section>
    <section class="py-6">
        <div class="container">
            <h3>Government Ministries</h3>
            <div class="row">
                @foreach ($ministry as $gov_ministry)
                <div class="col-sm-5  mb-2 mt-2">
                    <ul>
                        <h4>{{$gov_ministry->name}}</h4>

                        <h5>Contact Information</h5>

                        <li>
                            <span>Location: {{ (isset($gov_ministry->contactDetails->location) ? $gov_ministry->contactDetails->location : '') }}</span>
                        </li>
                        <li>
                            <span>Address: {{ (isset($gov_ministry->contactDetails->box) ? $gov_ministry->contactDetails->box : '') }}</span>
                        </li>
                        <li>
                            <span>Plot Number: {{ (isset($gov_ministry->contactDetails->plot_number) ? $gov_ministry->contactDetails->plot_number : '') }}</span>
                        </li>
                        <br>

                        <h5>Minister Information</h5>

                        <li>
                            <span>Name: {{ (isset($gov_ministry->minister->salutation) ? $gov_ministry->minister->salutation : '') }} {{ (isset($gov_ministry->minister->firstname) ? $gov_ministry->minister->firstname : '') }} </span>
                        </li>
                        <li>
                            <span>Lastname: {{ (isset($gov_ministry->minister->lastname) ? $gov_ministry->minister->lastname : '') }}</span>
                        </li>
                        <br>
                    </ul>
                </div>
                @endforeach

            </div>
        </div>
    </section>

    @include('website.partials.footer')
    @include('website.partials.scripts')
</body>

</html>