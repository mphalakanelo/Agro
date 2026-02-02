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
</head>

<body style="padding-top: 72px;">
  @include('website.partials.header')
  <section class="hero py-5 py-lg-7">
    <div class="container position-relative">
      <!-- Breadcrumbs -->
      <ol class="breadcrumb pl-0  justify-content-center">
        <li class="breadcrumb-item"><a href="{{ route('landingPage') }}">Home</a></li>
        <li class="breadcrumb-item active">Our Team</li>
      </ol>
      <h1 class="hero-heading">Meet Our Team</h1>
      <div class="row">
        <div class="col-xl-8 mx-auto">
          <p class="text-muted">
          <div class="d-flex align-items-center">
            We believe in Botswana Local Businesses, our core foundation is Botho,Tshwelelopelo, Team-work and the use of Technology to solve real life business problems

          </div>
          </p>
        </div>
      </div>
    </div>
  </section>
  <section class="py-6">
    <div class="container">
      <h6 class="subtitle text-center mb-4">Botswana Services Team</h6>
      <div class="row mb-7">
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="https://via.placeholder.com/300" alt="">
              <div class="team-circle bg-secondary-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Lame Gare</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">CEO &amp; Founder </p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\kaone-sebe.JPG') }}" alt="">
              <div class="team-circle bg-secondary-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Kaone Sebe</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Project Coordinator</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#">
              <img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\tumisang-mogotsi.JPG') }}" alt="Tumisang-Mogotsi">
              <div class="team-circle bg-secondary-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Tumisang Mogotsi</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">IT Technical Manager</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\bakang-diseko.JPG') }}" alt="">
              <div class="team-circle bg-secondary-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Bakang Diseko</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Administrator</p>
            </div>
          </div>
        </div>
      </div>
      {{-- <h6 class="subtitle text-center mb-4">Marketing</h6> --}}
      <div class="row">
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\letlamoreng-mogae.JPG') }}" alt="">
              <div class="team-circle bg-info-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Letlamoreng Mogae</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Systems Engineer/Analyst</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\tiro-letshwiti.JPG') }}" alt="">
              <div class="team-circle bg-info-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Tiro Letshwiti</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Software Developer/Engineer</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\tlamelo-mmolutsi.JPG') }}" alt="">
              <div class="team-circle bg-info-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Tlamelo Mmolutsi</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Junior Business Developer</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\kanelo-theo.JPG') }}" alt="">
              <div class="team-circle bg-info-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Kanelo Theo Mphala</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Software Developer/Engineer</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="https://via.placeholder.com/300" alt="">
              <div class="team-circle bg-info-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Pako Kenewendo</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Software Developer/Engineer</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="https://via.placeholder.com/300" alt="">
              <div class="team-circle bg-info-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Keneilwe Gaobonwe</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Consultant</p>
            </div>
          </div>
        </div>
        <div class="mb-3 mb-lg-0 col-sm-6 col-lg-3">
          <div class="card border-0 hover-animate bg-transparent"><a class="position-relative" href="#"><img class="card-img-top team-img" src="{{ asset('botswanaservices\img\team\caulen-kamwanga.jpg') }}" alt="">
              <div class="team-circle bg-info-light"></div>
            </a>
            <div class="card-body team-body text-center">
              <h6 class="card-title">Caulen Kamwanga</h6>
              <p class="card-subtitle text-muted text-xs text-uppercase">Graphics Designer</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  @include('website.partials.footer')
  @include('website.partials.scripts')
  <script src="{{ asset('js/scripts/autoComplete.js')  }}" defer></script>
</body>

</html>