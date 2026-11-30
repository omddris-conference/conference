$(document).ready(function () {

    if ($('#countdown').length > 0) {
        var startDate = new Date($('#countdown').data('date')).getTime();

        function updateCountdown() {
            var now = new Date().getTime();
            var diff = startDate - now;

            if (diff <= 0) {
                $('#countdown').html('<p>The conference has started!</p>');
                return;
            }

            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((diff % (1000 * 60)) / 1000);

            $('#days').text(days);
            $('#hours').text(hours);
            $('#minutes').text(minutes);
            $('#seconds').text(seconds);
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    $('.faq-question').click(function () {
        $(this).next('.faq-answer').slideToggle();
    });

    $('#attestation-box').hide();

    $('#categorie').change(function () {
        if ($(this).val() == 'Student') {
            $('#attestation-box').show();
        } else {
            $('#attestation-box').hide();
            $('#attestation').val('');
        }
    });

    $('#register-form').submit(function (event) {
        var errors = [];
        var email = $('#email').val().trim();
        var phone = $('#telephone').val().trim();

        if ($('#nom').val().trim() == '' || $('#prenom').val().trim() == '') {
            errors.push('Last name and first name are required.');
        }
        if (email.indexOf('@') == -1 || email.indexOf('.') == -1) {
            errors.push('Email is not valid.');
        }
        if (!/^[0-9]{10}$/.test(phone)) {
            errors.push('Phone must have 10 digits.');
        }
        if ($('#organisation').val().trim() == '') {
            errors.push('Organization is required.');
        }
        if ($('#categorie').val() == '') {
            errors.push('Please choose a category.');
        }
        if ($('#categorie').val() == 'Student' && $('#attestation').val() == '') {
            errors.push('Students must upload a school certificate.');
        }
        if ($('input[name="sessions[]"]:checked').length == 0) {
            errors.push('Please choose at least one session.');
        }
        if (!$('#conditions').is(':checked')) {
            errors.push('You must accept the terms of use.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            $('#js-errors').html('<div class="error">' + errors.join('<br>') + '</div>');
        }
    });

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
            $('#js-errors').html('<div class="error">' + errors.join('<br>') + '</div>');
        }
    });

    $('.delete').click(function () {
        return confirm('Are you sure you want to delete this?');
    });

});
