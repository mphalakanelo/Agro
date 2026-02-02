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
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-00K74NHT3S"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-00K74NHT3S');
    </script>
</head>

<body style="padding-top: 72px;">
    @include('website.partials.header')
    <section class="hero py-6 py-lg-7 text-white dark-overlay">
        <img class="bg-image" src="https://res.cloudinary.com/https-xyola-com/image/upload/v1599134405/home_section_bwx_v61opu.png'" alt="How can we help you today?">
        <div class="container overlay-content">
            <!-- Breadcrumbs -->
            <ol class="breadcrumb text-white justify-content-center no-border mb-0">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Categories</li>
            </ol>
            <h1 class="hero-heading">How can we help you today?</h1>
        </div>
    </section>
    <section class="py-6">
        <div class="container">
            <h5>CATEGORIES</h5>
            <div class="row">

                @foreach( range('a', 'z') as $letter)
                @if($grouped->has($letter))
                <div class="col-sm-3  mb-2 mt-2">
                    <ul style="">
                        <li>
                            <strong>{{ ucfirst($letter)}}</strong>
                        </li>
                        @foreach ($categories as $category)
                        @if($category->business_count > 0)
                        @if (substr($category->name, 0, 1) == $letter)

                        <li>
                            <a href="{{ route('search.index', ['query' => $category->name]) }}" class="text text-primary li-category-search"> {{ ucfirst($category->name) }} <span class="text text-dark">{{ $category->business_count }}</span></a>
                        </li>
                        @endif
                        @endif
                        @endforeach
                    </ul>
                </div>
                @endif
                @endforeach

            </div>
        </div>
    </section>

    @include('website.partials.footer')
    @include('website.partials.scripts')
</body>

</html>