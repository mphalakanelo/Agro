<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Botswana Services : Discover Local Business</title>

<!-- Token -->
<meta name="_token" content="{{ csrf_token() }}">

<!-- Google Font -->
{{-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Google fonts - Playfair Display-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700">
    <!-- Google fonts - Poppins-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,400i,700"> --}}
<!-- swiper-->
<link rel="stylesheet" href="{{ asset('botswanaservices/js/swiper/css/swiper.min.css') }}">
<!-- Magnigic Popup-->
<link rel="stylesheet" href="{{ asset('botswanaservices/vendor/nouislider/nouislider.css') }}">

<!-- Site favicon -->
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('template/vendors/images/b-favicon.png') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('template/vendors/styles/icon-font.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('botswanaservices/css/style.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('botswanaservices/css/custom.css') }}">

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
<link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">
{{-- for stars --}}

<link rel="stylesheet" type="text/css" href="{{ asset('template/src/plugins/jquery-whatsapp/floating-wpp.css') }}" defer>

<link href="{{ asset('template/src/plugins/bootstrap-star-rating/css/star-rating.min.css')}}" media="all" rel="stylesheet" type="text/css" />


<!-- CSS -->
<style>
    #topbar {
        padding: 0;
        font-size: 10px;
        height: 50px;
        transition: all 0.5s;
    }

    .tt-menu {
        background-color: white;
        width: 100%;
        height: auto;
        padding: 0.5rem;
        border: 1px solid #ccc;
        border: 1px solid rgba(0, 0, 0, 0.2);
        border-radius: 8px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, .2);

    }

    .tt-suggestion {
        padding: 3px 20px;
        font-size: 18px;
        line-height: 24px;
        width: 100%;
        cursor: pointer;
        color: black;
    }

    .twitter-typeahead {
        width: 100%;
    }

    .error {
        color: red;
    }



    /* effect-shine */
    a:hover {
        -webkit-mask-image: linear-gradient(-75deg, rgba(0, 0, 0, .6) 30%, #000 50%, rgba(0, 0, 0, .6) 70%);
        -webkit-mask-size: 200%;
        animation: shine 2s infinite;
    }

    @-webkit-keyframes shine {
        from {
            -webkit-mask-position: 150%;
        }

        to {
            -webkit-mask-position: -50%;
        }
    }
</style>