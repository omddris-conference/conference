$(document).ready(function () {

    if ($('#categorie').val() != 'Student') {
        $('#attestation-box').hide();
    }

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
            $('#js-errors').html('<div class="alert alert-danger">' + errors.join('<br>') + '</div>');
        }
    });

});