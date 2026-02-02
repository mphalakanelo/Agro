<!DOCTYPE html>
<html lang="en">

<head>


  @include('website.partials.head')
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
  <script data-ad-client="ca-pub-2755822404452956" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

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
      <div class="row">
        <div class="col-lg-4">
          <!-- pricing card-->
          <div class="card mb-5 mb-lg-0 border-0 shadow">
            <div class="card-body">
              <h2 class="text-base subtitle text-center text-primary py-3">Free</h2>
              <p class="text-muted text-center"><span class="h1 text-dark">P0</span><span class="ml-2">/ month</span></p>
              <hr>
              <ul class="fa-ul my-4">
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Single User</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>5GB Storage</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Unlimited Public Projects</li>
                <li class="mb-3 text-muted"><span class="fa-li"><i class="fas fa-times"></i></span>Community Access</li>
                <li class="mb-3 text-muted"><span class="fa-li"><i class="fas fa-times"></i></span>Unlimited Private Projects</li>
                <li class="mb-3 text-muted"><span class="fa-li"><i class="fas fa-times"></i></span>Dedicated Phone Support</li>
                <li class="mb-3 text-muted"><span class="fa-li"><i class="fas fa-times"></i></span>Monthly Status Reports</li>
              </ul>
              <div class="text-center"><a class="btn btn-outline-primary" href="#">Select</a></div>
            </div>
          </div>
          <!-- /pricing card -->
        </div>
        <div class="col-lg-4">
          <!-- pricing card-->
          <div class="card mb-5 mb-lg-0 border-0 card-highlight shadow-lg">
            <div class="card-status bg-primary"></div>
            <div class="card-body">
              <h2 class="text-base subtitle text-center text-primary py-3">Plus</h2>
              <p class="text-muted text-center"><span class="h1 text-dark">P30</span><span class="ml-2">/ month</span></p>
              <hr>
              <ul class="fa-ul my-4">
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Single User</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>5GB Storage</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Unlimited Public Projects</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Community Access</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Unlimited Private Projects</li>
                <li class="mb-3 text-muted"><span class="fa-li"><i class="fas fa-times"></i></span>Dedicated Phone Support</li>
                <li class="mb-3 text-muted"><span class="fa-li"><i class="fas fa-times"></i></span>Monthly Status Reports</li>
              </ul>
              <div class="text-center"><a class="btn btn-outline-primary" href="#">Select</a></div>
            </div>
          </div>
          <!-- /pricing card -->
        </div>
        <div class="col-lg-4">
          <!-- pricing card-->
          <div class="card mb-5 mb-lg-0 border-0 shadow">
            <div class="card-body">
              <h2 class="text-base subtitle text-center text-primary py-3">Pro</h2>
              <p class="text-muted text-center"><span class="h1 text-dark">P50</span><span class="ml-2">/ month</span></p>
              <hr>
              <ul class="fa-ul my-4">
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Single User</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>5GB Storage</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Unlimited Public Projects</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Community Access</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Unlimited Private Projects</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Dedicated Phone Support</li>
                <li class="mb-3"><span class="fa-li text-primary"><i class="fas fa-check"></i></span>Monthly Status Reports</li>
              </ul>
              <div class="text-center"><a class="btn btn-outline-primary" href="#">Select</a></div>
            </div>
          </div>
          <!-- /pricing card -->
        </div>
      </div>

    </div>
  </section>

  @include('website.partials.footer')
  @include('website.partials.scripts')
</body>

</html>