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
        <li class="breadcrumb-item active">About Us </li>
      </ol>
      <h1 class="hero-heading">About Us</h1>
    </div>
  </section>
  <section class="py-6">
    <div class="container">
      <div class="row">
        <div class="col-xl-8 col-lg-10 mx-auto">
          <div class="text-content">
            <h3>1. About Botswana Services</h3>
            <p>
              Botswana Services is a locally developed online business directory that assist various local companies and organizations. The web application performs a number of functions that initially help in the promotion of registered business information. This information can be used to assist customers in finding the necessary business service of their choice. This goes hand in hand with benefiting both the consumer body and the business body.
            </p>
            <h3> Why choose Botswana Services?</h3>
            <p> Botswana services has numerous benefits for the consumer and the business body.</p>
            <p> The consumer gets access to numerous platforms such as mobile applications and USSD webpages. Consumers can also review the services that Botswana services provides thus provoking convenience.</p>
            <p> The business body has access to a marketing honeypot when using this online service .They can put their services to a broader audience and this is a benefit. Botswana services offers free online advertisement for the first three months and free listing for 12 months.
              Botswana services also gives business users access to service reviews from customers thus helping in initial improvement of the business or organization.
            <h3>Potential target market </h3>
            </p>Botswana services online directory has a target market of large scale businesses, small scale business and also individual consumer bodies looking for a service. Aside for this the online platform also targets private companies and government offices.</p>
            <h3>Conclusion</h3>
            <p>Botswana services online directory is a platform that is specifically designed as the middle man between the consumer and the business thus providing efficient ways for consumer /business mutual benefit.</p>

            <p>Version 1.2&nbsp;- Effective date: January 01,{{ Carbon\Carbon::now()->year }}. </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('website.partials.footer')
  @include('website.partials.scripts')
</body>

</html>