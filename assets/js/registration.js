/* ==========================================================================
   Jaggu WebSuite - Registration Form Validation (JavaScript + jQuery)
   ========================================================================== */

$(document).ready(function () {
  const $form = $('#registrationForm');
  if (!$form.length) return;

  // Set default registration date to today if empty
  const $regDate = $('#registration_date');
  if ($regDate.length && !$regDate.val()) {
    const today = new Date().toISOString().split('T')[0];
    $regDate.val(today);
  }

  function setError(fieldId, errorId, message) {
    $('#' + fieldId).addClass('is-invalid');
    $('#' + errorId).text(message);
  }

  function clearErrors() {
    $('.form-control').removeClass('is-invalid');
    $('.error-text').text('');
    $('#clientErrorBanner').hide();
  }

  $form.on('reset', function () {
    setTimeout(clearErrors, 10);
  });

  $form.on('submit', async function (e) {
    e.preventDefault();
    clearErrors();
    let isValid = true;

    const fullName = $.trim($('#full_name').val());
    const dob = $('#dob').val();
    const gender = $('input[name="gender"]:checked').val();
    const email = $.trim($('#email').val());
    const mobile = $.trim($('#mobile').val());
    const address = $.trim($('#address').val());
    const state = $.trim($('#state').val());
    const district = $.trim($('#district').val());
    const pinCode = $.trim($('#pin_code').val());
    const qualification = $('#qualification').val();
    const collegeName = $.trim($('#college_name').val());
    const course = $.trim($('#course').val());
    const branch = $.trim($('#branch').val());
    const semester = $('#semester').val();
    const admissionYear = $.trim($('#admission_year').val());
    const regDate = $('#registration_date').val();

    if (fullName.length < 3 || !/^[a-zA-Z\s.]+$/.test(fullName)) {
      setError('full_name', 'err_full_name', 'Enter a valid full name (at least 3 letters).');
      isValid = false;
    }

    if (!dob) {
      setError('dob', 'err_dob', 'Date of birth is required.');
      isValid = false;
    } else {
      const dobDate = new Date(dob);
      const now = new Date();
      if (dobDate >= now) {
        setError('dob', 'err_dob', 'Date of birth must be in the past.');
        isValid = false;
      }
    }

    if (!gender) {
      $('#err_gender').text('Please select a gender.');
      isValid = false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      setError('email', 'err_email', 'Enter a valid email address.');
      isValid = false;
    }

    if (!/^[6-9]\d{9}$/.test(mobile)) {
      setError('mobile', 'err_mobile', 'Enter a valid 10-digit Indian mobile number.');
      isValid = false;
    }

    if (address.length < 5) {
      setError('address', 'err_address', 'Please enter your complete address.');
      isValid = false;
    }

    if (state === '') {
      setError('state', 'err_state', 'Please select your state.');
      isValid = false;
    }

    if (district.length < 2) {
      setError('district', 'err_district', 'Please enter your district.');
      isValid = false;
    }

    if (!/^\d{6}$/.test(pinCode)) {
      setError('pin_code', 'err_pin_code', 'Enter a valid 6-digit PIN code.');
      isValid = false;
    }

    if (qualification === '') {
      setError('qualification', 'err_qualification', 'Please select your qualification.');
      isValid = false;
    }

    if (collegeName.length < 3) {
      setError('college_name', 'err_college_name', 'Please enter your college name.');
      isValid = false;
    }

    if (course.length < 2) {
      setError('course', 'err_course', 'Please enter your course.');
      isValid = false;
    }

    if (branch.length < 2) {
      setError('branch', 'err_branch', 'Please enter your branch.');
      isValid = false;
    }

    if (semester === '') {
      setError('semester', 'err_semester', 'Please select your semester.');
      isValid = false;
    }

    if (!/^\d{4}$/.test(admissionYear) || parseInt(admissionYear, 10) < 2000 || parseInt(admissionYear, 10) > 2035) {
      setError('admission_year', 'err_admission_year', 'Enter a valid 4-digit admission year.');
      isValid = false;
    }

    if (!regDate) {
      setError('registration_date', 'err_registration_date', 'Registration date is required.');
      isValid = false;
    }

    if (!isValid) {
      $('#clientErrorBanner')
        .text('Please fix the highlighted errors before submitting the registration form.')
        .fadeIn();
      $('html, body').animate({ scrollTop: $('#registrationForm').offset().top - 90 }, 300);
      return;
    }

    const $btn = $('#submitBtn');
    const originalText = $btn.text();
    $btn.prop('disabled', true).text('Submitting...');

    const randomHex = Math.floor(100000 + Math.random() * 900000).toString();
    const registrationNumber = 'JW-' + new Date().getFullYear() + '-' + randomHex;

    const payload = {
      registration_number: registrationNumber,
      full_name: fullName,
      date_of_birth: dob,
      gender: gender,
      email: email,
      mobile: mobile,
      address: address,
      state: state,
      district: district,
      pin_code: pinCode,
      qualification: qualification,
      college_name: collegeName,
      course: course,
      branch: branch,
      semester: semester,
      admission_year: parseInt(admissionYear, 10),
      registration_date: regDate
    };

    const result = await supabaseInsertRegistration(payload);
    $btn.prop('disabled', false).text(originalText);

    if (!result.ok) {
      $('#clientErrorBanner').text(result.error).fadeIn();
      $('html, body').animate({ scrollTop: $('#registrationForm').offset().top - 90 }, 300);
      return;
    }

    sessionStorage.setItem(
      'jaggu_reg_success',
      JSON.stringify({
        ...payload,
        submitted_at: new Date().toLocaleString()
      })
    );

    window.location.href = 'success.html';
  });
});
