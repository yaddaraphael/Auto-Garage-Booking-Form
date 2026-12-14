jQuery(function ($) {
    const modal = $('#auto-garage-modal');
    const steps = $('.garage-step');
    const form  = $('#auto-garage-booking-form');

    function showStep(step) {
        steps.hide();
        steps.filter('[data-step="' + step + '"]').show();

        // Auto-scroll modal content to top
        const modalInner = $('.auto-garage-modal-inner');
        if (modalInner.length) {
            modalInner.scrollTop(0);
        }
    }

    function openModal() {
        // Reset form when modal opens (clean start)
        if (form.length && form[0]) {
            form[0].reset();
        }

        $('.garage-service-error').text('');

        modal.addClass('is-open').attr('aria-hidden', 'false');
        showStep(1);
    }

    function closeModal() {
        modal.removeClass('is-open').attr('aria-hidden', 'true');
    }

    // Open modal – triggered by any element with .auto-garage-trigger
    $(document).on('click', '.auto-garage-trigger', function (e) {
        e.preventDefault();
        if (!modal.length) return;
        openModal();
    });

    // Close modal when clicking background or X button
    $(document).on('click', '.auto-garage-close, .auto-garage-modal', function (e) {
        if ($(e.target).is('.auto-garage-modal, .auto-garage-close')) {
            closeModal();
        }
    });

    // Next Step Handler
    $(document).on('click', '.garage-next', function () {
        const next = $(this).data('next');
        if (!next) return;

        if (!$('input[name="service"]:checked').length) {
            $('.garage-service-error').text('Please select a service to continue.');
            return;
        }

        $('.garage-service-error').text('');
        showStep(next);
    });

    $(document).on('change', 'input[name="service"]', function () {
        $('.garage-service-error').text('');
    });

    // Back Step Handler
    $(document).on('click', '.garage-back', function () {
        const back = $(this).data('back');
        if (!back) return;
        showStep(back);
    });
});
