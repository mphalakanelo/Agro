$(function () {
    "use strict";
    $('._form').validate({
        ignore: [],
        rules: {
            email: {
                email: true,
                required:function() {
                    return !$("#cellphone").val();
                },
            },
            firstname: {
                required: true,
                minlength:2,
                maxlength:55,
            },
            lastname: {
                required: true,
                minlength:2,
                maxlength: 55,
            },
            cellphone: {
                minlength:8,
                required:function() {
                    return !$("#email").val();
                },
            },
            name: {
                required: true,
                minlength:2,
                maxlength:255,
            },
            description: {
                maxlength:255,
            },
            location : {
                required: true,
            },
            category : {
                required : true,
            },
        },
        messages :  {
            email : {
                email : "Please provide a valid user email.",
                required: "Please provide an email or cellphone",
            },
            cellphone : {
                required : "Please provide an email or cellphone",
            }
        },

        //display error alert on form submit
        invalidHandler: function(event, validator) {
                $('html, body').animate({
                    scrollTop: $(validator.errorList[0].element).offset().top - 200
                }, 1000);
            },
        submitHandler: function (form) {

            form.submit(); // submit the form

        },


    });

});
