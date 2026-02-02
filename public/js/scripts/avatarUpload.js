$(function() {
    "use strict";

    var btnOpenFileDialog = $('.btnOpenFileDialog');
    var btnUploadAvatar = $('.btnUploadAvatar');
    var btnClearAvatarInput = $('.clear-avatar-input');
    var savingHtml = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
    var btnRemoveAvatar = $('.btnRemoveAvatar');
    var avatarInput = $('.avatar-input');
    var avatarModalForm = $('#modal_avatar_upload')
    var avatarImage = $('.avatar-image');
    var uploadError = $('.upload-error');

    //btn open file input dialogs
    btnOpenFileDialog.on('click', (e) => {
        e.preventDefault();
        //TODO
        avatarInput[0].click();
    });

    //

    $(document).on('input', '.avatar-input', () => {
        let fileVal = this.querySelector('.avatar-input');
        var reader = new FileReader();
        reader.onload = function(e) {
            //TODO
            $(avatarImage).attr('src', e.target.result);
        }
        reader.readAsDataURL(fileVal.files[0]);
    });

    btnRemoveAvatar.on('click', (e) => {
        e.preventDefault();
        //TODO
        const deleteURL = btnRemoveAvatar.data('url');
        $.ajax({
            headers: {
                'X-CSRF-Token': $('meta[name="_token"]').attr('content')
            },
            method: 'DELETE',
            url: deleteURL,
            data: {},
            dataType: "JSON",
            beforeSend: function() {
                btnRemoveAvatar.html(savingHtml);
            },
            success: function(response) {
                btnRemoveAvatar.html('<i class="icon-copy fa fa-trash-o" aria-hidden="true"></i>');

                $.toast({
                    heading: 'Success',
                    text: response.message,
                    icon: 'success',
                    position: 'top-right',
                });

                //TODO
            },
            error: function(err) {
                btnRemoveAvatar.html('<i class="icon-copy fa fa-trash-o" aria-hidden="true"></i>');

                $.toast({
                    heading: 'Error',
                    text: response.message,
                    icon: 'Error',
                    position: 'top-right',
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

    //reads the image and passes it to avatarImg src for preview
    function readImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $(avatarImage).attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }



    $(btnUploadAvatar).on('click', (e) => {
        e.preventDefault();
        var input = document.querySelector('.avatar-input');
        var data = new FormData();

        const uploadURL = btnUploadAvatar.data('url');
        //TODO


        var fileAvailable = checkFileIsSelected(input);

        if (fileAvailable) {

            // data.append('avatar',input.files[0]);
            data.append('avatar', fileAvailable);
            btnUploadAvatar.html('uploading..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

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

                    return response.json();
                })
                .then(res => {
                    btnUploadAvatar.text('Upload');
                    //TODO
                    if (res.errorBag) {

                        $.toast({
                            heading: 'Error',
                            text: 'Error uploading picture</a>',
                            showHideTransition: 'fade',
                            icon: 'error'
                        })
                        uploadError.text('');
                    } else {
                        $.toast({
                            heading: 'Success',
                            text: 'Succesfully uploaded profile picture.',
                            showHideTransition: 'slide',
                            icon: 'success'
                        })
                        uploadError.html('<span class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i></span>' + res.errorBag.avatar);

                    }

                })
                .catch(error => {

                });

        } else {
            uploadError.html('<span class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i></span>Please select a file to upload.');
        }





    });



});