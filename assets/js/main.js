/* ==========================================================================
   Jaggu WebSuite - Main JavaScript & jQuery
   ========================================================================== */

$(document).ready(function () {
  // Mobile navigation toggle
  $('#navToggle').on('click', function () {
    $('#navLinks').toggleClass('open');
  });

  // Close mobile menu when a link is clicked
  $('#navLinks a').on('click', function () {
    $('#navLinks').removeClass('open');
  });

  // Contact form client-side validation
  const $contactForm = $('#contactForm');
  if ($contactForm.length) {
    $contactForm.on('submit', function (e) {
      e.preventDefault();
      let isValid = true;

      const name = $.trim($('#contactName').val());
      const email = $.trim($('#contactEmail').val());
      const subject = $.trim($('#contactSubject').val());
      const message = $.trim($('#contactMessage').val());

      $('.error-text').text('');
      $('.form-control').removeClass('is-invalid');
      $('#contactStatus').hide();

      if (name.length < 2) {
        $('#contactName').addClass('is-invalid');
        $('#contactNameError').text('Please enter your full name.');
        isValid = false;
      }

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        $('#contactEmail').addClass('is-invalid');
        $('#contactEmailError').text('Please enter a valid email address.');
        isValid = false;
      }

      if (subject.length < 3) {
        $('#contactSubject').addClass('is-invalid');
        $('#contactSubjectError').text('Please enter a subject.');
        isValid = false;
      }

      if (message.length < 10) {
        $('#contactMessage').addClass('is-invalid');
        $('#contactMessageError').text('Message must be at least 10 characters.');
        isValid = false;
      }

      if (isValid) {
        $('#contactStatus')
          .removeClass('alert-error')
          .addClass('alert-success')
          .text('Thank you, ' + name + '! Your message has been recorded. (Connect a mail endpoint or PHP handler for live email delivery.)')
          .fadeIn();
        $contactForm[0].reset();
      }
    });
  }
});
