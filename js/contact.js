$(document).ready(function () {

    $('#contact-form').submit(function (event) {
        var errors = [];
        var email = $('#email').val().trim();

        if ($('#nom').val().trim() == '') {
            errors.push('Name is required.');
        }
        if (email.indexOf('@') == -1 || email.indexOf('.') == -1) {
            errors.push('Email is not valid.');
        }
        if ($('#objet').val().trim() == '') {
            errors.push('Subject is required.');
        }
        if ($('#message').val().trim().length < 10) {
            errors.push('Message must have at least 10 characters.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            $('#js-errors').html('<div class="alert alert-danger">' + errors.join('<br>') + '</div>');
        }
    });

});