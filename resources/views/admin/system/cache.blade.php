
@extends('layouts.app')

@section('title', 'Cache Management')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">

            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-arrow-repeat me-2"></i>
                        Cache Management
                    </h3>
                </div>

                <div class="card-body">

                    {{-- Global Feedback and Confirmation Modal --}}
                    @include('components.global-feedback')

                    <div class="alert alert-warning border-0 rounded-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Clearing application cache removes cached configuration,
                        routes, views, and optimization files.
                    </div>

                    <p class="text-muted mb-4">
                        Clear Laravel application and optimization caches.
                    </p>

                    {{-- AJAX Feedback --}}
                    <div
                        id="cacheAjaxFeedback"
                        class="mb-3"
                        role="status"
                        aria-live="polite">
                    </div>

                    <div class="row align-items-center">

                        {{-- Progress --}}
                        <div class="col-md-9 col-12 mb-3">

                            <div class="d-flex justify-content-between mb-2">

                                <span id="cacheProgressLabel" class="fw-semibold">
                                    Ready to clear cache
                                </span>

                                <span id="cacheProgressPercent" class="fw-bold">
                                    0%
                                </span>

                            </div>

                            <div
                                id="cacheProgressBarWrapper"
                                class="progress"
                                role="progressbar"
                                aria-label="Cache clearing progress"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="0"
                                style="height: 24px;">

                                <div
                                    id="cacheProgressBar"
                                    class="progress-bar progress-bar-striped bg-danger"
                                    style="width: 0%; transition: width .2s ease;">
                                </div>

                            </div>

                        </div>

                        {{-- Action --}}
                        <div class="col-md-3 col-12 mb-3 mt-4">

                            <button
                                type="button"
                                id="clearCacheBtn"
                                class="btn btn-danger w-100"
                                data-confirm="Are you sure you want to clear application cache? Cached configuration, routes, views and optimization files will be cleared."
                                data-confirm-title="Clear Application Cache?"
                                data-confirm-button="Yes, Clear Cache"
                                data-confirm-color="danger"
                                data-confirm-icon="bi-trash3-fill"
                                data-confirm-icon-color="text-danger">

                                <i class="bi bi-trash3-fill me-1"></i>
                                Clear Application Cache

                            </button>

                            <div
                                id="cacheLoading"
                                class="d-none text-muted mt-2 text-center">

                                <span
                                    class="spinner-border spinner-border-sm text-danger me-1"
                                    role="status"
                                    aria-hidden="true">
                                </span>

                                Please wait, clearing cache...

                            </div>

                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    'use strict';

    const button = document.getElementById('clearCacheBtn');
    const progressBar = document.getElementById('cacheProgressBar');
    const progressWrapper = document.getElementById('cacheProgressBarWrapper');
    const progressPercent = document.getElementById('cacheProgressPercent');
    const progressLabel = document.getElementById('cacheProgressLabel');
    const loading = document.getElementById('cacheLoading');
    const feedback = document.getElementById('cacheAjaxFeedback');

    if (
        !button ||
        !progressBar ||
        !progressWrapper ||
        !progressPercent ||
        !progressLabel ||
        !loading ||
        !feedback
    ) {
        console.error('Cache management elements not found.');
        return;
    }

    const clearUrl = @json(route('system.cache.clear'));
    const csrfToken = @json(csrf_token());

    let requestRunning = false;
    let progress = 0;
    let progressTimer = null;

    /**
     * Progress update.
     */
    function updateProgress(value, label) {

        progress = Math.max(0, Math.min(100, value));

        progressBar.style.width = progress + '%';
        progressPercent.textContent = Math.floor(progress) + '%';

        progressWrapper.setAttribute(
            'aria-valuenow',
            Math.floor(progress)
        );

        progressLabel.textContent = label;
    }

    /**
     * Stop progress.
     */
    function stopProgress() {

        if (progressTimer !== null) {
            clearInterval(progressTimer);
            progressTimer = null;
        }
    }

    /**
     * Display feedback.
     */
    function showFeedback(type, message) {

        feedback.replaceChildren();

        const alert = document.createElement('div');

        alert.className =
            'alert alert-' +
            (type === 'success' ? 'success' : 'danger') +
            ' alert-dismissible fade show shadow-sm border-0 rounded-3';

        alert.setAttribute('role', 'alert');

        const icon = document.createElement('i');

        icon.className = type === 'success'
            ? 'bi bi-check-circle-fill me-2'
            : 'bi bi-x-circle-fill me-2';

        const text = document.createElement('span');
        text.textContent = message;

        const close = document.createElement('button');

        close.type = 'button';
        close.className = 'btn-close';
        close.setAttribute('data-bs-dismiss', 'alert');
        close.setAttribute('aria-label', 'Close');

        alert.append(icon, text, close);

        feedback.appendChild(alert);
    }

    /**
     * Start progress.
     */
    function startProgress() {

        stopProgress();

        progressBar.classList.remove('bg-success');

        progressBar.classList.add(
            'bg-danger',
            'progress-bar-animated'
        );

        updateProgress(0, 'Starting cache clear...');

        progressTimer = setInterval(function () {

            if (progress < 90) {

                updateProgress(
                    Math.min(90, progress + Math.max(1, (90 - progress) * 0.08)),
                    'Clearing application cache...'
                );

            } else if (progress < 95) {

                updateProgress(
                    Math.min(95, progress + 0.2),
                    'Waiting for server response...'
                );

            }

        }, 150);
    }

    /**
     * Perform cache clearing request.
     */
    async function clearApplicationCache() {

        if (requestRunning) {
            return;
        }

        requestRunning = true;

        button.disabled = true;
        loading.classList.remove('d-none');

        feedback.replaceChildren();

        startProgress();

        try {

            const response = await fetch(clearUrl, {

                method: 'POST',

                credentials: 'same-origin',

                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },

                body: JSON.stringify({})

            });

            const responseText = await response.text();

            let data;

            try {
                data = JSON.parse(responseText);
            } catch (error) {

                throw new Error(
                    response.status === 419
                        ? 'Session expired. Refresh the page and try again.'
                        : response.status === 401
                            ? 'Please log in again.'
                            : 'Invalid server response. Check application logs.'
                );
            }

            if (!response.ok || !data.success) {

                throw new Error(
                    data.message || 'Unable to clear application cache.'
                );
            }

            stopProgress();

            updateProgress(
                100,
                'Cache cleared successfully!'
            );

            progressBar.classList.remove(
                'bg-danger',
                'progress-bar-animated'
            );

            progressBar.classList.add('bg-success');

            showFeedback(
                'success',
                data.message || 'Application cache cleared successfully.'
            );

        } catch (error) {

            stopProgress();

            progressBar.classList.remove(
                'bg-success',
                'progress-bar-animated'
            );

            progressBar.classList.add('bg-danger');

            updateProgress(progress, 'Cache clearing failed.');

            showFeedback(
                'error',
                error.message || 'Something went wrong.'
            );

            console.error('Cache clear error:', error);

        } finally {

            requestRunning = false;

            button.disabled = false;
            loading.classList.add('d-none');

        }
    }

    /**
     * Global confirmation modal integration.
     *
     * Uses existing globalConfirmBtn.
     */
    const confirmButton = document.getElementById('globalConfirmBtn');

    if (!confirmButton) {
        console.error('Global confirmation button not found.');
        return;
    }

    confirmButton.addEventListener('click', function () {

        const modalElement = document.getElementById('globalConfirmModal');

        if (!modalElement) {
            return;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        // Run only when cache confirmation is active.
        if (!cacheConfirmationPending) {
            return;
        }

        cacheConfirmationPending = false;

        modal.hide();

        clearApplicationCache();

    });

    let cacheConfirmationPending = false;

    /**
     * Open existing global confirmation modal.
     */
    button.addEventListener('click', function () {

        if (requestRunning) {
            return;
        }

        const modalElement = document.getElementById('globalConfirmModal');
        const messageElement = document.getElementById('globalConfirmMessage');
        const titleElement = document.getElementById('globalConfirmModalLabel');
        const iconElement = document.getElementById('globalConfirmIcon');

        if (
            !modalElement ||
            !messageElement ||
            !titleElement ||
            !iconElement ||
            !window.bootstrap
        ) {
            console.error('Global confirmation modal is unavailable.');
            return;
        }

        messageElement.textContent = button.dataset.confirm;

        titleElement.textContent =
            button.dataset.confirmTitle;

        iconElement.innerHTML =
            '<i class="bi bi-trash3-fill text-danger display-3"></i>';

        confirmButton.innerHTML =
            '<i class="bi bi-trash3 me-1"></i> Yes, Clear Cache';

        confirmButton.className = 'btn btn-danger';

        cacheConfirmationPending = true;

        bootstrap.Modal.getOrCreateInstance(modalElement).show();

    });

});
</script>
@endpush
