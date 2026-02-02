<!DOCTYPE html>
<html lang="en">
    <head>

        <script data-ad-client="ca-pub-2755822404452956" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
        @include('website.partials.head')
        <link rel="stylesheet" href="{{ asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.css') }}">

    </head>
    <body style="padding-top: 72px;">
        @include('website.partials.header')
        <section class="hero py-6 py-lg-7 text-white dark-overlay"><img class="bg-image" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/photo/photo-1522143049013-2519756a52d4.jpg" alt="How can we help you today?">
            <div class="container overlay-content">
              <!-- Breadcrumbs -->
              <ol class="breadcrumb text-white justify-content-center no-border mb-0">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Contact                         </li>
              </ol>
              <h1 class="hero-heading">How can we help you today?</h1>
            </div>
          </section>
          <section class="py-6">
            <div class="container">
              <div class="row">
                <div class="col-md-4 text-center text-md-left mb-4 mb-md-0">
                  {{-- <div class="icon-rounded mb-4 bg-primary-light">
                    <svg class="svg-icon w-2rem h-2rem text-primary">
                      <use xlink:href="#map-location-1"> </use>
                    </svg>
                  </div> --}}
                  <h3 class="h5"> <i class="icon-copy dw dw-home"></i> Address</h3>
                  <p class="text-muted">Plot 22211<br>Phase 4<br>Gaborone, <strong>Botswana</strong></p>
                </div>
                <div class="col-md-4 text-center text-md-left mb-4 mb-md-0">
                 {{--  <div class="icon-rounded mb-4 bg-primary-light">

                  </div> --}}
                  <h3 class="h5"> <i class="icon-copy dw dw-support"></i> Call center</h3>
                  <p class="text-muted">We reply to all missed calls.</p>
                  <p class="text-muted"><strong>+267 73512090(beMobile)</strong></p>
                  <p class="text-muted"><strong>+267 74781408(Mascom)</strong></p>
                </div>
                <div class="col-md-4 text-center text-md-left mb-4 mb-md-0">
                  {{-- div class="icon-rounded mb-4 bg-primary-light">
                    <svg class="svg-icon w-2rem h-2rem text-primary">
                      <use xlink:href="#mail-1"> </use>
                    </svg>
                  </div> --}}
                  <h3 class="h5"> <i class="icon-copy dw dw-email"></i> Electronic support</h3>
                  <p class="text-muted">Please feel free to write an email to us or to use our electronic ticketing system.</p>
                  <ul class="list-unstyled text-muted">
                   {{-- <li>info@botswanaservices.co.bw</li>--}}
                   {{-- <li>support@botswanaservices.co.bw</li>--}}
                   <li class="email"><a href="mailto:info@botswanaservices.co.bw">For more information</a></li>
                    <li class="email"><a href="mailto:support@botswanaservices.co.bw">contact support</a></li>

                  </ul>
                </div>
              </div>
            </div>
          </section>
          <section class="py-6 bg-gray-100">
            <div class="container">
              <h2 class="h4 mb-5">Contact form</h2>
              <div class="row">
                <div class="col-md-7 mb-5 mb-md-0">
                  <form class="form" id="contact-form" data-url="{{ route('enquiryStore') }}">
                    @csrf
                    <div class="controls">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label class="form-label" for="name">Your firstname *</label>
                            <input class="form-control firstname" type="text" name="firstname" id="firstname" placeholder="Enter your firstname" required="required">
                            <div class="text text-warning firstname-error " id="firstname-error"></div>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label class="form-label" for="surname">Your lastname *</label>
                            <input class="form-control lastname" type="text" name="lastname" id="lastname" placeholder="Enter your  lastname" required="required">
                            <div class="text text-warning lastname-error " id="lastname-error"></div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="form-label" for="email">Your email *</label>
                        <input class="form-control email" type="email" name="email" id="email" placeholder="Enter your  email" required="required">
                        <div class="text text-warning email-error " id="email-error"></div>
                      </div>
                      <div class="form-group">
                        <label class="form-label" for="subject">Subject*</label>
                        <input class="form-control subject" type="subject" name="subject" id="subject" placeholder="subject" required="required">
                        <div class="text text-warning subject-error " id="subject-error"></div>

                      </div>
                      <div class="form-group">
                        <label class="form-label" for="subject">Enquiry Type*</label>
                        <select class="select form-control enquiry" id="enquiry_type_id" name="enquiry_type_id" style="width:100% !important;" >
                            <option value="">Select Enquiry Type</option>
                            @foreach($enquirytype as $enquiryType)
                                <option value="{{ $enquiryType->id }}">{{ $enquiryType->name }}</option>
                            @endforeach
                        </select>
                      </div>
                      <div class="form-group">
                        <label class="form-label" for="message">Your message for us *</label>
                        <textarea class="form-control message" rows="4" name="message" id="message" placeholder="Enter your message" required="required"></textarea>
                        <div class="text text-warning message-error " id="message-error"></div>
                      </div>
                      {{--captcha--}}
                      <div class="form-group mt-3 mb-3">
                        <div class="captcha">
                            <span>{!! captcha_img('flat') !!}</span>
                            <button type="button" class="btn btn-danger" class="refresh-captcha" id="refresh-captcha">
                                &#x21bb;
                            </button>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <input id="captcha" type="text" class="form-control captcha" placeholder="Enter Captcha" name="captcha">
                        <div class="text text-warning captcha-error" id="captcha-error"></div>
                    </div>

                    {{--end of captcha--}}
                      <button type="submit" class="btn btn-outline-primary" value="{{ route('enquiryStore') }}" id="btnsubmit">Send message</button>
                    </div>
                  </form>
                </div>
                <div class="col-md-5">
                  <div class="pl-lg-4">
                    <p class="text-muted">Send us a message if you any messages or enquiries. </p>
                    <p class="text-muted">Botswana Services is created and managed by Solid Care Services PTY (LTD) based in Gaborone,Botswana. </p>
                    <div class="social">
                      <ul class="list-inline">
                        <li class="list-inline-item"><a href="https://twitter.com/BServicesOnline" target="_blank"><i class="fab fa-twitter"></i></a></li>
                        <li class="list-inline-item"><a href="https://www.facebook.com/search/top?q=Botswana%20Services%20Online" target="_blank"><i class="fab fa-facebook"></i></a></li>
                        <li class="list-inline-item"><a href="https://www.instagram.com/botswanaservices3/" target="_blank"><i class="fab fa-instagram"></i></a></li>
                        {{-- <li class="list-inline-item"><a href="#" target="_blank"><i class="fab fa-pinterest"></i></a></li>
                        <li class="list-inline-item"><a href="#" target="_blank"><i class="fab fa-vimeo"></i></a></li> --}}
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

        @include('website.partials.footer')
        @include('website.partials.scripts')
        <script src="{{  asset('template/src/plugins/jquery-validation/dist/jquery.validate.min.js')}}" defer></script>
        <script src="{{  asset('template/src/plugins/jquery-toast/dist/jquery.toast.min.js')  }}" defer></script>

    <script>
        $(document).ready(function () {

            $("#contact-form").validate({
                ignore: [],
                rules: {

                    firstname: {
                        required: true,
                        minlength:2,
                        maxlength:15,
                    },
                    lastname: {
                        required: true,
                        minlength:2,
                        maxlength: 15,

                    },
                    email: {
                        required: true,
                        minlength:8,
                        email:true,
                    },
                    subject: {
                        required: true,
                        minlength:8,
                    },
                    message: {
                        required: true,
                    },
                },
                messages:{
                    firstname: {
                        required: "Please provide a First Name",
                    },
                    lastname: {
                        required: "Please provide a Last Name",
                    },
                    subject: {
                        required: "Please provide a subject",
                    },
                },
                //display error alert on form submit
                invalidHandler: function(event, validator) {
                        $('html, body').animate({
                            scrollTop: $(validator.errorList[0].element).offset().top - 200
                        }, 1000);
                    },
                submitHandler: function (form) {
                    //form.submit(); // submit the form
                    var firstname = $("#firstname" ).val();
                    var lastname = $("#lastname" ).val();
                    var email = $("#email" ).val();
                    var subject = $("#subject" ).val();
                    var message = $("#message" ).val();
                    var captcha = $("#captcha").val();
                    var enquiry_type_id = $("#enquiry_type_id").val();
                    var btnsubmit = $("#btnsubmit" );
                    console.log('URL');
                    //console.log('enquiry')
                    const URL = $("#btnsubmit").val();
                    console.log(URL);
                    $.ajax({
                            type: "POST",
                            url: URL,
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token()}}'},
                            dataType: "JSON",
                            data: {
                                firstname : firstname,
                                lastname  : lastname,
                                email : email,
                                subject : subject,
                                message : message,
                                captcha : captcha,
                                enquiry_type_id : enquiry_type_id,
                            },
                            beforeSend : function(){
                                $(btnsubmit).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                            },
                            success: function (response ,textStatus, xhr) {
                                if(response .errorBag){
                                    $('html, body').animate({
                                        scrollTop: $('#contact-form').offset().top - 200
                                    }, 1000);

                                    if(response.errorBag.firstname){
                                        $('.firstname-error').text(response.errorBag.firstname);
                                        $('.firstname').addClass('form-control-warning');
                                    }

                                    if(response.errorBag.lastname){
                                        $('.lastname-error').text(response.errorBag.lastname);
                                        $('.lastname').addClass('form-control-warning');
                                    }

                                    if(response.errorBag.email){
                                        $('.email-error').text(response.errorBag.email);
                                        $('.email').addClass('form-control-warning');
                                    }

                                    if(response.errorBag.message){
                                        $('.message-error').text(response.errorBag.message);
                                        $('.message').addClass('form-control-warning');
                                    }

                                    if(response.errorBag.captcha){
                                        $('.captcha-error').text(response.errorBag.captcha);
                                        $('.captcha').addClass('form-control-warning');
                                    }
                                    if(response.errorBag.enquiry_type_id){
                                        $('.enquiry_type_id-error').text(response.errorBag.enquiry_type_id);
                                        $('.enquiry_type_id').addClass('form-control-warning');
                                    }
                                    $(btnsubmit).text('Send Message');
                                }else{
                                    $(btnsubmit).text('Send Message');

                                    $('.firstname-error').text('');
                                    $('.firstname').removeClass('form-control-warning');

                                    $('.lastname-error').text('');
                                    $('.lastname').removeClass('form-control-warning');

                                    $('.email-error').text('');
                                    $('.email').removeClass('form-control-warning');

                                    $('.message-error').text('');
                                    $('.message').removeClass('form-control-warning');

                                    $('.captcha-error').text('');
                                    $('.captcha').removeClass('form-control-warning');

                                    $('.enquiry_type_id-error').text('');
                                    $('.enquiry_type_id').removeClass('form-control-warning');

                                    $.toast({
                                        heading: 'Success',
                                        text: response.message,
                                        showHideTransition: 'slide',
                                        icon: 'success'
                                    });
                                    console.log(response);
                                }

                            },
                            error: function(err){
                                $(btnsubmit).text('Send Message');
                                $.toast({
                                    heading: 'Error',
                                    text: err.message,
                                    howHideTransition: 'slide',
                                    icon: 'error'
                                });
                                console.log(err);

                            }
                        });

                },


            });
        });
    </script>

    <script type="text/javascript">
        setInterval(() => {
            $.ajax({
                type: 'GET',
                url: 'refresh-captcha',
                success: function (data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        }, 60000);

    </script>
    </body>
</html>
