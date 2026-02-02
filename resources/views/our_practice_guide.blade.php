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
        <li class="breadcrumb-item active">Our Practice Guide </li>
      </ol>
      <h1 class="hero-heading">Our Practice Guide</h1>
    </div>
  </section>
  <section class="py-6">
    <div class="container">
      <div class="row">
        <div class="col-xl-8 col-lg-10 mx-auto">
          <div class="text-content">
            <h3>BOTSWANA SERVICES REGISTRATION GUIDE</h3>
            <p>1. AFTER OPENING THE WEBSITE www.botswanaservices.co.bw IT WILL TAKE YOU TO THE HOMEPAGE</p>
            <p>2. ON THE HOME PAGE GO TO LOGIN LINK OR REGISTER BUSINESS LINK</p>
            <p>3. YOU WILL SEE LOGIN OR SIGN UP AND TO CREATE AN ACCOUNT CLICK SIGN UP </p>
            <p>4. CREATE AN ACCOUNT WITH YOUR EMAIL ADDRESS OR PHONE NUMBER </p>
            <p>5. ENTER YOUR EMAIL ADDRESS OR PHONE NUMBER AND PASSWORD, CONFIRM PASSWORD AND SIGN UP</p>
            <p>6. NAVIGATE BACK TO THE LOG IN PAGE. ENTER YOUR EMAIL OR NUMBER AND PASSWORD</p>
            <p>7. YOU WILL BE DIRECTED TO YOUR HOMEPAGE WHERE YOU WILL SEE LINKS ON THE LEFT PANE</p>
            <p>8. CLICK ON ADD BUSINESS ON AND INSERT THE FOLLOWING INFORMATION</p>
            <p> ENTER YOUR BUSINESS NAME</p>
            <p> DESCRIPTION OF WHAT YOUR BUSINESS OFFERS OR SERVICES (LESS THAN 300 CHARACTERS) </p>
            <p> BUSINESS CATEGORY(SERVICE)</p>
            <p> ENTER LOCATION </p>
            <p> Location should have the following</p>
            <p>-CITY/TOWN/VILLAGE</p>
            <p>-WARD</p>
            <p>-PLOT NO </p>
            <p>-BUILDING NAME(optional)</p>
            <p>-OFFICE NO(optional)</p>
            <p> • BUSINESS CONTACT INFORMATION </p>
            <p>-BUSINESS CELLPHONE</p>
            <p>-BUSINESS EMAIL</p>
            <p>-LANDLINE</p>
            <p>-POSTAL BOX</p>
            <p>- WEBSTITE</p>
            <p>• SELECT OPERATNG HOURS</p>
            <p>• AFTER SELECTING OPERATING HOURS CLICK SAVE BUTTON AND YOUR BUSINESS WILL BE REGISTERED</p>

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