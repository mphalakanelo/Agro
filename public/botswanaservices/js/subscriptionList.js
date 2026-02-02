$(function() {
    "use strict";


    $('#subscription_form').validate({
        ignore: [],
        rules: {
            email: {
                required: true,
                email: true,
            },
        },
        messages: {
            email: {
                required: "Please provide Email",
            },
        },
        //display error alert on form submit
        invalidHandler: function(event, validator) {
            $('html, body').animate({
                scrollTop: $(validator.errorList[0].element).offset().top - 200
            }, 1000);
        },
        submitHandler: function(form) {

            //form.submit(); // submit the form
            var emailVal = $("#email").val();

            //TODO

            const URL = $("#subscription_form").data("url");
            //TODO
            $.ajax({
                type: "POST",
                url: URL,
                headers: { 'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content') },
                data: {
                    email: emailVal,

                },
                dataType: "JSON",
                beforeSend: function() {
                    $(btnsubmit_subscribe).html('Subscribing.. <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                },
                success: function(response) {
                    $(btnsubmit_subscribe).html('<i class="fa fa-paper-plane text-lg"></i>');
                    if (response.errorBag) {
                        //check if each field has any error

                        if (response.errorBag.email) {
                            $('.email-error').text(response.errorBag.email);
                            $(email).addClass('form-control-warning')
                        }

                    } else {

                        $(email).removeClass('form-control-warning');
                        $('.email-error').text('');

                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            icon: 'success',
                            position: 'top-right',
                        });

                        //TODO
                    }
                },
                error: function(err) {
                    $(btnsubmit_subscribe).html('<i class="fa fa-paper-plane text-lg"></i>');
                    $.toast({
                        heading: 'Error',
                        text: err,
                        icon: 'Error',
                        position: 'top-right',
                    });
                    //TODO

                }
            });
        },
    });


});