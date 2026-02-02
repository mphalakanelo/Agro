<header class="header">

    <!-- Navbar-->
    <nav class="navbar navbar-expand-lg fixed-top shadow navbar-light bg-white">
        <div class="container-fluid">

            <div class="d-flex align-items-center">
                <a class="navbar-brand py-1" href="{{ route('landingPage') }}">
                    <img style="width:200px;" src="{{asset('template/vendors/images/bts.png')}}" alt="Botswana Services">
                </a>
                <form class="form-inline d-none d-sm-flex" action="{{ route('search.index') }}" method="GET" id="search">
                    <div class="input-label-absolute input-label-absolute-left input-reset input-expand ml-lg-2 ml-xl-3">
                        <label class="label-absolute" for="search_search"><i class="fa fa-search"></i><span class="sr-only">What are you looking for?</span></label>
                        <div id="search-bar" data-url="{{ route('searchAutoCompleteData') }}">
                            <input class="form-control form-control-sm border-0 shadow-0 bg-gray-200 textAutoComplete" id="search_search" type="text" name="name" placeholder="Search" aria-label="Search">
                        </div>
                        {{-- <button class="btn btn-reset btn-sm" type="reset"><i class="fa-times fas"></i></button> --}}
                        <button class="btn btn-reset btn-sm" type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation"><i class="fa fa-bars"></i></button>
            <!-- Navbar Collapse -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <form class="form-inline mt-4 mb-2 d-sm-none" action="{{ route('search.index') }}" method="GET" id="searchcollapsed">
                    <div class="input-label-absolute input-label-absolute-left input-reset w-100">
                        <label class="label-absolute" for="searchcollapsed_search"><i class="fa fa-search"></i><span class="sr-only">What are you looking for?</span></label>
                        <div id="search-bar" data-url="{{ route('searchAutoCompleteData') }}">
                            <input class="form-control form-control-sm border-0 shadow-0 bg-gray-200 textAutoComplete" id="searchcollapsed_search" name="name" placeholder="Search" aria-label="Search">
                        </div>
                        {{-- <button class="btn btn-reset btn-sm" type="reset"><i class="fa-times fas">           </i></button> --}}
                        <button class="btn btn-reset btn-sm" type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>
                <ul class="navbar-nav ml-auto">
                    {{-- <li class="nav-item"><a class="nav-link m-2" href="{{ route('ministries') }}">Government Services</a> --}}
                    {{-- <li class="nav-item"><h1><a class="nav-link m-2" href="{{ route('categoriesPage') }}">Categories</a></h1>
                    <li class="nav-item">
                        <h1><a class="nav-link m-2" href="{{ route('contactPage') }}">Contact</a></h1>--}}
                    <li class="nav-item">
                        <h1><a class="nav-link m-2" href="{{ route('promotionsPage') }}">Promotions</a></h1>

                    <li class="nav-item">
                        <h1><a id="active-a" class="nav-link m-2" href="{{ route('categoriesPage') }}">Categories</a></h1>
                    <li class="nav-item">
                        <h1><a id="active-a" class="nav-link m-2" href="{{ route('contactPage') }}">Contact</a></h1>
                    </li>

                    <li class="nav-item ml">
                        <a class="nav-link btn btn-info text text-white m-2" href="{{ route('login') }}">Log In</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-warning text text-white m-2" href="{{ route('register') }}">Register Your Business</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- /Navbar -->

    <div class="alert alert-warning alert-danger bg-danger" role="alert" style="margin-top:50px">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <p id="text"> Covid-19 alert! Save lives by staying indoors for more info visit <a href="{{ route('covidmessagePage') }}" class="text text-white">Botswana Services Covid 19 message </a> </p>

    </div>

</header>
<script>
    // Add active class to the current button (highlight it)
    var header = document.getElementById("active-a");
    var btns = header.getElementsByClassName("m-2");
    for (var i = 0; i < btns.length; i++) {
        btns[i].addEventListener("click", function() {
            var current = document.getElementsByClassName("active");
            current[0].className = current[0].className.replace(" active", "");
            this.className += " active";
        });
    }
</script>