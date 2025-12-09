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

        // Clear summary box
        $('#garage-summary').empty();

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

        showStep(next);

        // When reaching Step 4 → Build Summary
        if (parseInt(next, 10) === 4) {
            const summaryHtml = `
                <p><strong>Service:</strong> ${$('input[name="service"]:checked').val() || ''}</p>
                <p><strong>Phone:</strong> ${$('#garage-phone').val()}</p>
                <p><strong>Type:</strong> ${$('input[name="delivery_type"]:checked').val() || ''}</p>
                <p><strong>Date:</strong> ${$('#garage-date').val()}</p>
                <p><strong>Time:</strong> ${$('#garage-time').val()}</p>
                <p><strong>Comments:</strong> ${$('#garage-comments').val()}</p>
                <p><strong>Name:</strong> ${$('#garage-first-name').val()} ${$('#garage-last-name').val()}</p>
                <p><strong>Email:</strong> ${$('#garage-email').val()}</p>
                <p><strong>Vehicle:</strong> 
                    ${$('#garage-year').val()} 
                    ${$('#garage-make').val()} 
                    ${$('#garage-model').val()}
                </p>
            `;
            $('#garage-summary').html(summaryHtml);
        }
    });

    // Back Step Handler
    $(document).on('click', '.garage-back', function () {
        const back = $(this).data('back');
        if (!back) return;
        showStep(back);
    });
});
