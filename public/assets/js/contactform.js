
/*================================= 
    Contact Form
===================================*/



(function ($) {
    'use strict';
    /*
     * Ajax Contact Form 
     */
    $(function () {
        // Get the form.
        var form = $('#contact-form');
        // Get the messages div.
        var formMessages = $('.form-messege');
        // Set up an event listener for the contact form.
        $(form).submit(function (e) {
            // Stop the browser from submitting the form.
            e.preventDefault();
            // Serialize the form data.
            var formData = $(form).serialize();
            // Submit the form using AJAX.
            $.ajax({
                    type: 'POST',
                    url: $(form).attr('action'),
                    data: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .done(function (response) {
                    var successMessage = response && response.message ? response.message : response;

                    $(formMessages).removeClass('error');
                    $(formMessages).addClass('success');
                    $(formMessages).text(successMessage);

                    $('#contact-form input,#contact-form textarea').val('');
                })
                .fail(function (data) {
                    var errorMessage = 'Oops! An error occured and your message could not be sent.';

                    $(formMessages).removeClass('success');
                    $(formMessages).addClass('error');

                    if (data.responseJSON && data.responseJSON.message) {
                        errorMessage = data.responseJSON.message;
                    } else if (data.responseText && data.responseText !== '') {
                        errorMessage = data.responseText;
                    }

                    $(formMessages).text(errorMessage);
                });
        });

    });

})(jQuery);
