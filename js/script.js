// jQuery validation for the registration form.
$(function () {
    const $form = $('#registrationForm');
    const $mobile = $('#mobile');

    function showError(fieldName, message) {
        $('[data-error-for="' + fieldName + '"]').text(message);
        $('[name="' + fieldName + '"]').addClass('invalid');
    }

    // Keep only digits and allow a maximum of ten digits in the mobile field.
    $mobile.on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        $('[data-error-for="mobile"]').text('');
        $(this).removeClass('invalid');
    });

    $form.on('input change', 'input:not(#mobile), select', function () {
        const fieldName = $(this).attr('name');
        $('[data-error-for="' + fieldName + '"]').text('');
        $(this).removeClass('invalid');
    });

    $form.on('submit', function (event) {
        let isValid = true;
        $('[data-error-for]').text('');
        $form.find('.invalid').removeClass('invalid');

        if ($('#fullName').val().trim().length < 2) {
            showError('full_name', 'Please enter your full name.');
            isValid = false;
        }

        const email = $('#email').val().trim();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showError('email', 'Please enter a valid email address.');
            isValid = false;
        }

        if (!/^\d{10}$/.test($mobile.val())) {
            showError('mobile', 'Enter exactly 10 digits.');
            isValid = false;
        }

        ['college', 'department', 'event_name'].forEach(function (fieldName) {
            const $field = $('[name="' + fieldName + '"]');
            if (!$field.val()) {
                showError(fieldName, 'This field is required.');
                isValid = false;
            }
        });

        if (!$('#declaration').is(':checked')) {
            $('[data-error-for="declaration"]').text('Please accept the declaration.');
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();
            const $firstInvalid = $form.find('.invalid').first();
            if ($firstInvalid.length) {
                $firstInvalid.trigger('focus');
            }
            return;
        }

        $('#submitButton').prop('disabled', true).text('Submitting...');
    });

    $form.on('reset', function () {
        window.setTimeout(function () {
            $('[data-error-for]').text('');
            $form.find('.invalid').removeClass('invalid');
            $('#submitButton').prop('disabled', false).text('Submit');
        }, 0);
    });
});
