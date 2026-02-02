$(function() {
    "use strict";

    var btnOpenFileDialog = $('.btnOpenFileDialog');
    var fileInputfield = $('#logo-input');
    var logoImg = $('.avatar-photo');
    var spinner = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
    var btnUploadLogo = $('.btnUploadLogo');
    var fileUploadError = $('.fileUploadError');
    var btnRemoveLogo = $('.btnRemoveLogo');



    btnRemoveLogo.on('click', (e) => {
        e.preventDefault();
        //TODO
        const deleteURL = btnRemoveLogo.data('url');
        $.ajax({
            headers: {
                'X-CSRF-Token': $('meta[name="_token"]').attr('content')
            },
            method: 'DELETE',
            url: deleteURL,
            data: {},
            dataType: "JSON",
            beforeSend: function() {
                btnRemoveLogo.html(spinner);
            },
            success: function(response) {
                btnRemoveLogo.html('<i class="icon-copy fa fa-trash-o" aria-hidden="true"></i>');
                $.toast({
                    heading: 'Success',
                    text: response.message,
                    icon: 'success',
                    position: 'top-right',
                    loader: true, // Change it to false to disable loader
                    loaderBg: '#179248db' // To change the background
                });
            },
            error: function(err) {
                btnRemoveLogo.html('<i class="icon-copy fa fa-trash-o" aria-hidden="true"></i>');
                $.toast({
                    heading: 'Error',
                    text: err,
                    icon: 'error',
                    position: 'top-right',
                    loader: true, // Change it to false to disable loader
                    loaderBg: '#179248db' // To change the background
                });
                //TODO
            }
        });

    });



    /*makes sure the user has picked a file, and then passes the file data back.*/
    function checkFileIsSelected(imgElement) {

        var fileInput = imgElement;
        var fileIsSelected = fileInput && fileInput.files && fileInput.files[0];
        if (fileIsSelected)
            return fileInput.files[0];
        else
            return false;
    }

    ///btn open file input dialogs
    btnOpenFileDialog.on('click', () => {
        //TODO
        fileInputfield.trigger('click');
    });

    $(document).on('input', '.logo-input', () => {
        let fileVal = this.querySelector('.logo-input');
        var reader = new FileReader();
        reader.onload = function(e) {
            //TODO
            $(logoImg).attr('src', e.target.result);
        }
        reader.readAsDataURL(fileVal.files[0]);
    });

    btnUploadLogo.on('click', (e) => {
        e.preventDefault();
        //TODO
        var data = new FormData();
        const uploadURL = btnUploadLogo.data('url');
        //TODO
        var fileInput = document.querySelector('.logo-input');

        var fileAvailable = checkFileIsSelected(fileInput);

        if (fileAvailable) {

            data.append('logo', fileAvailable);

            $('.btnUploadLogo').html('uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
            setTimeout(() => {

                fetch(uploadURL, {
                        headers: {
                            'X-CSRF-Token': $('meta[name="_token"]').attr('content')
                        },
                        method: 'POST',
                        body: data,
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw Error(response.statusText);
                        }
                        //TODO
                        return response.json();
                    })
                    .then(res => {
                        $('.btnUploadLogo').html('<i class="icon-copy fa fa-upload" aria-hidden="true"></i>');
                        //TODO
                        if (res.errorBag) {
                            fileUploadError.html('<span class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i></span>' + res.errorBag.logo);
                        } else {
                            $('.profilePictureModal').modal('hide');
                            var userIcon = document.getElementById("user-icon");
                            fileUploadError.text('');
                            $.toast({
                                heading: 'Success',
                                text: res.message,
                                icon: 'success',
                                position: 'top-right',
                                loader: true, // Change it to false to disable loader
                                loaderBg: '#179248db' // To change the background
                            });

                        }

                    })
                    .catch(error => {
                        console.error(error);
                        $.toast({
                            heading: 'Error',
                            text: error.message,
                            icon: 'error',
                            position: 'top-right',
                            loader: true, // Change it to false to disable loader
                            loaderBg: '#179248db' // To change the background
                        });
                        $('.btnUploadLogo').html('<i class="icon-copy fa fa-upload" aria-hidden="true"></i>');
                    });
            }, 1000);

        } else {
            fileUploadError.html('<span class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i></span>Please select a file to upload.');
        }
    });

});