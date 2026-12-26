// Client-side validation using JavaScript and jQuery
$(document).ready(function () {
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    // Helper: show error message and highlight field
    function setError(fieldSelector, errorSelector, message) {
        $(fieldSelector).removeClass('is-valid').addClass('is-invalid');
        $(errorSelector).text(message);
    }

    // Helper: clear error and mark field valid
    function setSuccess(fieldSelector, errorSelector) {
        $(fieldSelector).removeClass('is-invalid').addClass('is-valid');
        $(errorSelector).text('');
    }

    // Individual field validation functions
    function validateFullName() {
        const value = $('#fullName').val().trim();
        if (value === '') {
            setError('#fullName', '#fullNameError', 'Full name is required.');
            return false;
        }
        if (value.length < 3) {
            setError('#fullName', '#fullNameError', 'Full name must be at least 3 characters.');
            return false;
        }
        setSuccess('#fullName', '#fullNameError');
        return true;
    }

    function validateEmail() {
        const value = $('#email').val().trim();
        if (value === '') {
            setError('#email', '#emailError', 'Email address is required.');
            return false;
        }
        if (!emailPattern.test(value)) {
            setError('#email', '#emailError', 'Please enter a valid email address.');
            return false;
        }
        setSuccess('#email', '#emailError');
        return true;
    }

    function validatePhone() {
        const value = $('#phone').val().trim();
        // Strip spaces, dashes, and parentheses to count digits
        const digitsOnly = value.replace(/[\s\-()]/g, '').replace(/^\+/, '');
        if (value === '') {
            setError('#phone', '#phoneError', 'Phone number is required.');
            return false;
        }
        if (!/^\d{10,15}$/.test(digitsOnly)) {
            setError('#phone', '#phoneError', 'Enter a valid 10 to 15 digit phone number.');
            return false;
        }
        setSuccess('#phone', '#phoneError');
        return true;
    }

    function validateGender() {
        const selected = $('input[name="gender"]:checked').val();
        if (!selected) {
            $('#genderGroup').addClass('is-invalid');
            $('#genderError').text('Please select your gender.');
            return false;
        }
        $('#genderGroup').removeClass('is-invalid');
        $('#genderError').text('');
        return true;
    }

    function validateDob() {
        const value = $('#dob').val().trim();
        if (value === '') {
            setError('#dob', '#dobError', 'Date of birth is required.');
            return false;
        }
        const selectedDate = new Date(value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (selectedDate >= today) {
            setError('#dob', '#dobError', 'Date of birth must be in the past.');
            return false;
        }
        setSuccess('#dob', '#dobError');
        return true;
    }

    function validateCourse() {
        const value = $('#course').val();
        if (value === '') {
            setError('#course', '#courseError', 'Please select a course.');
            return false;
        }
        setSuccess('#course', '#courseError');
        return true;
    }

    function validateAddress() {
        const value = $('#address').val().trim();
        if (value === '') {
            setError('#address', '#addressError', 'Residential address is required.');
            return false;
        }
        if (value.length < 10) {
            setError('#address', '#addressError', 'Please enter a complete address (at least 10 characters).');
            return false;
        }
        setSuccess('#address', '#addressError');
        return true;
    }

    // Real-time jQuery event listeners
    $('#fullName').on('blur input', validateFullName);
    $('#email').on('blur input', validateEmail);
    $('#phone').on('blur input', validatePhone);
    $('#dob').on('blur change', validateDob);
    $('#course').on('blur change', validateCourse);

    // Gender radio pill highlight & validation
    $('input[name="gender"]').on('change', function () {
        $('.radio-option').removeClass('selected');
        $(this).closest('.radio-option').addClass('selected');
        validateGender();
    });

    // Address character counter & validation
    $('#address').on('input blur', function () {
        const length = $(this).val().length;
        $('#addressCount').text(length + ' / 250');
        validateAddress();
    });

    // Reset button clears validation states and character counter
    $('#resetBtn').on('click', function () {
        $('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
        $('.error-msg').text('');
        $('.radio-option').removeClass('selected');
        $('#addressCount').text('0 / 250');
    });

    // Form submission validation
    $('#registrationForm').on('submit', function (e) {
        const isNameValid = validateFullName();
        const isEmailValid = validateEmail();
        const isPhoneValid = validatePhone();
        const isGenderValid = validateGender();
        const isDobValid = validateDob();
        const isCourseValid = validateCourse();
        const isAddressValid = validateAddress();

        const isFormValid =
            isNameValid &&
            isEmailValid &&
            isPhoneValid &&
            isGenderValid &&
            isDobValid &&
            isCourseValid &&
            isAddressValid;

        if (!isFormValid) {
            // Stop submission and focus the first invalid field
            e.preventDefault();
            const firstInvalid = $('.is-invalid').first();
            if (firstInvalid.length) {
                $('html, body').animate(
                    { scrollTop: firstInvalid.offset().top - 100 },
                    300
                );
            }
        }
        // If valid, allow the form to submit normally to process.php via POST
    });
});
