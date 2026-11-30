{{-- Success Message --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3"
         role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
    </div>
@endif

{{-- Error Message --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3"
         role="alert">
        <i class="bi bi-x-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
    </div>
@endif

{{-- Warning Message --}}
@if (session('warning'))
    <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 rounded-3"
         role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
    </div>
@endif

{{-- Validation Errors --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3"
         role="alert">
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
    </div>
@endif


{{-- =========================================================
     GLOBAL CONFIRMATION MODAL
========================================================= --}}

<div class="modal fade"
     id="globalConfirmModal"
     tabindex="-1"
     aria-labelledby="globalConfirmModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-sm">

        <div class="modal-content border-0 shadow rounded-4">

            <div class="modal-body text-center p-4">

                <div class="mb-3" id="globalConfirmIcon">
                    <i class="bi bi-exclamation-circle-fill text-warning display-3"></i>
                </div>

                <h5 class="fw-bold" id="globalConfirmModalLabel">
                    Are you sure?
                </h5>

                <p class="text-muted small mb-4"
                   id="globalConfirmMessage">
                    Do you want to continue this action?
                </p>

                <div class="d-flex justify-content-center gap-2">

                    <button type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancel
                    </button>

                    <button type="button"
                            class="btn btn-primary"
                            id="globalConfirmBtn">
                        <i class="bi bi-check-circle me-1"></i>
                        Yes, Continue
                    </button>

                </div>

            </div>

        </div>

    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------------------------------------------------------
     | AUTO DISMISS ALERTS
     --------------------------------------------------------- */

    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {

        setTimeout(function () {

            if (alert.isConnected && window.bootstrap) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }

        }, 5000);

    });


    /* ---------------------------------------------------------
     | GLOBAL CONFIRMATION SYSTEM
     |
     | Supported:
     | js-confirm
     | js-delete-confirm (backward compatible)
     |
     | Forms that open in a new tab/window (target="_blank")
     | close this modal right after submitting, because the
     | current page never navigates away.
     |
     | Optional: data-confirm-close="true" forces the modal to
     | close after submit (for example, file downloads).
     |
     --------------------------------------------------------- */

    const modalElement = document.getElementById('globalConfirmModal');
    const confirmBtn = document.getElementById('globalConfirmBtn');
    const messageElement = document.getElementById('globalConfirmMessage');
    const titleElement = document.getElementById('globalConfirmModalLabel');
    const iconElement = document.getElementById('globalConfirmIcon');

    if (!modalElement || !confirmBtn || !window.bootstrap) {
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    let currentForm = null;
    let submitting = false;


    /* ---------------------------------------------------------
     | DOES THE FORM STAY ON THIS PAGE?
     |
     | True when the form opens in another tab/window or is
     | explicitly marked with data-confirm-close.
     --------------------------------------------------------- */

    function staysOnCurrentPage(form) {

        if (form.dataset.confirmClose === 'true') {
            return true;
        }

        const target = (form.getAttribute('target') || '').toLowerCase();

        return target !== '' && target !== '_self';

    }


    /* ---------------------------------------------------------
     | RESET MODAL
     --------------------------------------------------------- */

    function resetConfirmation() {

        currentForm = null;
        submitting = false;

        confirmBtn.disabled = false;

        confirmBtn.className = 'btn btn-primary';

        confirmBtn.innerHTML =
            '<i class="bi bi-check-circle me-1"></i> Yes, Continue';

        titleElement.textContent = 'Are you sure?';

        iconElement.innerHTML =
            '<i class="bi bi-exclamation-circle-fill text-warning display-3"></i>';

    }


    /* ---------------------------------------------------------
     | INTERCEPT CONFIRMATION FORMS
     --------------------------------------------------------- */

    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        // Delete forms retain their existing class.
        // All other forms can use js-confirm.
        const needsConfirmation =
            form.matches('form.js-confirm, form.js-delete-confirm');

        if (!needsConfirmation) {
            return;
        }

        // Allow the confirmed form to submit normally.
        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();

        if (currentForm || submitting) {
            return;
        }

        // Validate before showing confirmation.
        if (!form.reportValidity()) {
            return;
        }

        currentForm = form;

        // Custom title.
        titleElement.textContent =
            form.dataset.confirmTitle || 'Are you sure?';

        // Custom confirmation message.
        messageElement.textContent =
            form.dataset.confirm ||
            form.dataset.deleteMessage ||
            'Do you want to continue this action?';

        // Custom button label.
        const buttonLabel =
            form.dataset.confirmButton || 'Yes, Continue';

        // Custom button color.
        const buttonColor =
            form.dataset.confirmColor || 'primary';

        confirmBtn.className = 'btn btn-' + buttonColor;

        confirmBtn.innerHTML =
            '<i class="bi bi-check-circle me-1"></i> ' +
            buttonLabel;

        // Custom icon.
        const icon =
            form.dataset.confirmIcon ||
            'bi-exclamation-circle-fill';

        const iconColor =
            form.dataset.confirmIconColor ||
            'text-warning';

        iconElement.innerHTML =
            '<i class="bi ' + icon + ' ' +
            iconColor + ' display-3"></i>';

        modal.show();

    });


    /* ---------------------------------------------------------
     | CONFIRM ACTION
     --------------------------------------------------------- */

    confirmBtn.addEventListener('click', function () {

        if (!currentForm || submitting) {
            return;
        }

        // Final validation.
        if (!currentForm.reportValidity()) {
            return;
        }

        const form = currentForm;

        // The form opens elsewhere (new tab) or downloads a file.
        // This page will not reload, so close the modal right away.
        if (staysOnCurrentPage(form)) {

            form.dataset.confirmed = 'true';

            form.requestSubmit();

            // Safety: the flag is normally removed by the submit
            // handler above, but never leave it behind.
            delete form.dataset.confirmed;

            resetConfirmation();

            modal.hide();

            return;

        }

        // Normal form: the page navigates, so show the processing state.
        submitting = true;

        confirmBtn.disabled = true;

        confirmBtn.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>' +
            'Processing...';

        form.dataset.confirmed = 'true';

        // Submit original form.
        form.requestSubmit();

    });


    /* ---------------------------------------------------------
     | MODAL CLOSED
     --------------------------------------------------------- */

    modalElement.addEventListener('hidden.bs.modal', function () {

        if (!submitting) {
            resetConfirmation();
        }

    });

    window.addEventListener('pageshow', function () {

        resetConfirmation();

    });

});
</script>