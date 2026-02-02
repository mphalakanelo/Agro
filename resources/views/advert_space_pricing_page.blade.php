<!DOCTYPE html>
<html lang="en">

<head>
    @include('website.partials.head')
</head>

<body style="padding-top: 72px;">
    @include('website.partials.header')
    <section class="hero py-5 py-lg-7">
        <div class="container position-relative">
            <!-- Breadcrumbs -->
            <ol class="breadcrumb pl-0  justify-content-center">
                <li class="breadcrumb-item"><a href="{{ route('landingPage') }}">Home</a></li>
                <li class="breadcrumb-item active">Plans & Pricing</li>
            </ol>
            <h1 class="hero-heading">Plans & Pricing</h1>
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <p class="text-lg text-muted mb-5">Flexible options that move with you</p>
                    <p class="mb-0"><a href="#" class="btn btn-primary mr-4">Get started</a><a href="#" class="btn btn-outline-primary">Contact sales</a></p>
                </div>
            </div>
        </div>
    </section>
    <section class="py-6">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <table class="table table-hover table-stripped table-inverse table-responsive center">
                        <caption>Advert Space Pricing Plans</caption>
                        <thead class="thead-dark thead-inverse">
                            <tr>
                                <th scope="col">Advert</th>
                                <th scope="col">Placement</th>
                                <th scope="col">Size (Pizels-px)</th>
                                <th scope="col">Price per/month</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td scope="row">Main Banner</td>
                                <td scope="row">Homepage/Landing Page</td>
                                <td scope="row">1349*257</td>
                                <td scope="row">P1000.00</td>
                            </tr>
                            <tr>
                                <td scope="row">Square Board</td>
                                <td scope="row">Search Page</td>
                                <td scope="row">1349*129</td>
                                <td scope="row">P1200.00</td>
                            </tr>
                            <tr>
                                <td scope="row">Skinned Leaderboard</td>
                                <td scope="row">Search Page</td>
                                <td scope="row">986*99</td>
                                <td scope="row">P250.00</td>
                            </tr>
                            <tr>
                                <td scope="row">Site Take-Over</td>
                                <td scope="row">All Unites on the site</td>
                                <td scope="row">Main Banner, Square-board & Skinned Leaderboard</td>
                                <td scope="row">P2500.00</td>
                            </tr>
                            <tr>
                                <td scope="row">Sponsored Email</td>
                                <td scope="row">Banner with Email</td>
                                <td scope="row">986*86</td>
                                <td scope="row">P250.00</td>
                            </tr>
                            <tr>
                                <td scope="row">Sponsored Newsletter Small Area</td>
                                <td scope="row">Banner with newsletter</td>
                                <td scope="row">312*149</td>
                                <td scope="row">P200.00</td>
                            </tr>
                            <tr>
                                <td scope="row">Sponsored Newsletter Large Area</td>
                                <td scope="row">Banner with newsletter</td>
                                <td scope="row">990*102</td>
                                <td scope="row">P350.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    @include('website.partials.footer')
    @include('website.partials.scripts')
</body>

</html>