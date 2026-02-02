<!DOCTYPE html>
<html lang="en">

<head>

  <script data-ad-client="ca-pub-2755822404452956" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
  @include('website.partials.head')
  <link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('botswanaservices/css/landingpage.css') }}">

</head>

<body style="padding-top: 72px;">
  @include('website.partials.header')
  <section class="hero py-6 py-lg-7 text-white dark-overlay"><img class="bg-image" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/photo-1522143049013-2519756a52d4.jpg" alt="How can we help you today?">
    <div class="container overlay-content">
      <!-- Breadcrumbs -->
      <ol class="breadcrumb text-white justify-content-center no-border mb-0">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item active">Promotions </li>
      </ol>
      <h1 class="hero-heading">Deals today?</h1>
    </div>
  </section>

  <section class="py-6">
    <div class="container">
      <div class="row mb-5">
        <div class="col-md-8">
          <p class="subtitle text-secondary">Discover Local Businesses.</p>
          <h2>Deals this week <span class="text text-success"><i class="fa fa-registered" aria-hidden="true"></i> </span></h2>
        </div>
      </div>
      <div class="row">
        @foreach ($promotions as $promotion)
        <div class="col-sm-4 mb-2 mt-2">
          <div class="card-border" style="height:500px; overflow:hidden;">
            <div class="card-th">
              <p class="text text-center p-2"><span class="badge badge-success">
                  Ends on:
                  {{
                    date('d-m-Y', strtotime($promotion->created_at . '+' . (int)$promotion->validity . 'days'))         
                  }}
                </span></p>
            </div>
            <div class="card-body p-1">
              <a href="{{isset($promotion->image) ? Storage::disk('s3')->url($promotion->image) : '' }}" target="_blank">
                <h6 style="text-align: center;" class="m-2"><a class="text-decoration-none text-dark" href="#">{{ ucfirst(Str::substr($promotion->name, 0, 1))}}{{ strtolower(Str::substr($promotion->name, 1, Str::length($promotion->name))) }} </a></h6>
              </a>
              <div class="">
                <center>
                  <a href="{{isset($promotion->image) ? Storage::disk('s3')->url($promotion->image) : '' }}" target="_blank">
                    <img style="max-width: 100%; max-height: 100%; display: block; " class="img-thumbnail img-fluid image" style="width: auto; height: auto;" src=" {{ isset($promotion->image) ? Storage::disk('s3')->url($promotion->image) : '' }} ">
                  </a>
                </center>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  @include('website.partials.footer')
  @include('website.partials.scripts')
</body>

</html>