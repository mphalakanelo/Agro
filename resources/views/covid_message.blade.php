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
<section class="hero py-5 py-lg-7">
  <div class="container position-relative">
    <!-- Breadcrumbs -->
    <ol class="breadcrumb pl-0  justify-content-center">
      <li class="breadcrumb-item"><a href="{{ route('landingPage') }}">Home</a></li>
      <li class="breadcrumb-item active">Covid 19 Message Of Encouragement </li>
    </ol>

    <body style="padding-top: 72px;">
      <section class="hero py-6 py-lg-7 text-white dark-overlay">
        <div class="swiper-container hero-slider swiper-container-fade swiper-container-horizontal">
          <div class="swiper-wrapper dark-overlay" style="transition-duration: 0ms;">
            <div class="swiper-slide" style="background-image: url('template/vendors/images/caulen/cvd1.jpg');  object-fit: cover; width: 1349px; height:256px; opacity: 1; transform: translate3d(0px, 0px, 0px); transition-duration: 0ms;"></div>
            <div class="swiper-slide swiper-slide-prev" style="background-image: url('template/vendors/images/caulen/design 2.jpg'); width: 1349px; object-fit: cover; height:256px; opacity: 1; transform: translate3d(-1349px, 0px, 0px); transition-duration: 0ms;"></div>
            <div class="swiper-slide swiper-slide-active" style="background-image: url('template/vendors/images/caulen/design3.jpg') ;object-fit: cover; width: 1349px; height:256px; opacity: 1; transform: translate3d(-2698px, 0px, 0px); transition-duration: 0ms;"></div>
            <div class="swiper-slide swiper-slide-next" style="background-image: url('template/vendors/images/caulen/untitled-1.jpg'); object-fit: cover; width: 1349px; height:256px; opacity: 0; transform: translate3d(-4047px, 0px, 0px); transition-duration: 0ms;"></div>
          </div>
          <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
        </div>
      </section>


      <h1 class="hero-heading">Covid 19 Message pandemic message</h1>
  </div>
</section>
<section class="py-6">
  <div class="container">
    <div class="row">
      <div class="col-xl-8 col-lg-10 mx-auto">
        <div class="text-content">
          <h3>A MESSAGE TO OUR LOVELY CLIENTS DURING THE COVID 19 PANDEMIC</h3>

          <p>Dearest Clientelle</p>

          <p>In light of the developments regarding COVID-19, We at Botswana Services would like to first say that our thoughts are with those affected by the virus in Botswana and around the globe. At Botswana Services, the well-being and safety of our teams, clients and communities are our top priority. As we closely monitor the evolving impact, we are implementing ongoing measures to ensure the health and safety of our staff, while also maintaining the highest level of service to our clients. </p>

          <p>We are keeping up with the guidance of the World Health Organization, CDC and state and local authorities related to travel, quarantine, meetings and events, and we will continue to adjust our guidance accordingly.</p>

          <p>We encourage our users to continue adhering to covid 19 guidlines to help protect and prevent catching the virus.These include social distancing, wearing a facial mask,sanitising regularly and avoiding large social gatherings. </p>

          <p>In the meantime, we want to assure you that we will continue to provide uninterrupted service to you and your constituencies. As we navigate through these challenging times, As a team we are reminded of how fortunate we are to be part of this strong community that supports each other to accomplish great things. It is the power of this community that will propel us through this to better times.</p>

          <p>On behalf of all of your colleagues at Botswana Services, we wish you, your teams and your loved ones health and safety</p>

          <p> All The Best,</p>
          <p>Botswana Services Team</p>
        </div>
      </div>
    </div>
  </div>
</section>
<p>Version 1.2&nbsp;- Effective date: January 01,{{ Carbon\Carbon::now()->year }}. </p>

@include('website.partials.header')
@include('website.partials.scripts')
</body>

</html>