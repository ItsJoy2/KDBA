@extends('layouts.app')

@section('title', 'Vakalatnama Sticker Orders')

@section('content')
    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Vakalatnama Sticker Orders</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Sticker Orders
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- App Content --}}
    <div class="app-content">
        <div class="container-fluid">

            {{-- Global Feedback Messages --}}
            @include('components.global-feedback')

                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                                {{-- Left Side: Title --}}
                                <div>
                                    {{-- <h3 class="card-title mb-0">
                                        All Sticker Orders
                                        <span class="badge text-bg-primary ms-2">
                                            Total: {{ $orders->total() }}
                                        </span>
                                    </h3> --}}
                                </div>

                                {{-- Right Side: Create Order --}}
                                @if (auth()->user()->hasPermission('vakalatnama.create'))
                                    <a href="{{ route('admin.vakalatnama.create') }}"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Create Sticker
                                    </a>
                                @endif

                            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">

                        {{-- Card Header --}}
                        <div class="card-header">

                            <form method="GET"
                                  action="{{ route('admin.vakalatnama.index') }}"
                                  id="orderFilterForm">

                                <div class="d-flex flex-wrap justify-content-end align-items-end gap-2">

                                    {{-- Search --}}
                                    <div>
                                        <label for="orderSearch" class="form-label small mb-1">
                                            Search
                                        </label>

                                        <input type="search"
                                               name="search"
                                               id="orderSearch"
                                               value="{{ request('search') }}"
                                               class="form-control form-control-sm"
                                               placeholder="Order no., member name, membership no."
                                               style="width: 260px">
                                    </div>

                                    {{-- Payment Status --}}
                                    <div>
                                        <label for="paymentStatus" class="form-label small mb-1">
                                            Payment Status
                                        </label>

                                        <select name="payment_status"
                                                id="paymentStatus"
                                                class="form-select form-select-sm"
                                                style="width: 175px">

                                            <option value="">All Payment Statuses</option>

                                            @foreach (['unpaid', 'pending', 'paid', 'rejected'] as $status)
                                                <option value="{{ $status }}"
                                                    @selected(request('payment_status') === $status)>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    {{-- Filter --}}
                                    <div>
                                        <button type="submit"
                                                class="btn btn-sm btn-primary">
                                            <i class="bi bi-funnel me-1"></i>
                                            Filter
                                        </button>
                                    </div>

                                    {{-- Clear --}}
                                    @if (request()->hasAny(['search', 'payment_status']))
                                        <div>
                                            <a href="{{ route('admin.vakalatnama.index') }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Clear filters">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                                Clear
                                            </a>
                                        </div>
                                    @endif

                                </div>
                            </form>

                        </div>

                        {{-- Card Body --}}
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">

                                    <thead>
                                        <tr>
                                            <th class="ps-3" width="55">#</th>
                                            <th>Order No.</th>
                                            <th>Member</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-end">Total</th>
                                            <th class="text-center">Payment</th>
                                            <th class="text-center">Order Status</th>
                                            <th>Date</th>
                                            <th class="text-end pe-3">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($orders as $order)

                                            @php
                                                $paymentStatusClass = match ($order->payment_status) {
                                                    'paid' => 'success',
                                                    'pending' => 'info',
                                                    'rejected' => 'danger',
                                                    'unpaid' => 'warning',
                                                    default => 'secondary',
                                                };

                                                $orderStatusClass = match ($order->status) {
                                                    'completed', 'approved' => 'success',
                                                    'processing' => 'info',
                                                    'pending' => 'warning',
                                                    'rejected', 'cancelled' => 'danger',
                                                    default => 'secondary',
                                                };

                                                $existingTransaction = $order->transaction;

                                                $canRecordPayment =
                                                    auth()->user()->hasPermission('vakalatnama.pay')
                                                    && $order->payment_status !== 'paid'
                                                    && (
                                                        ! $existingTransaction
                                                        || $existingTransaction->status === 'rejected'
                                                    );

                                                // All stickers must be issued/ready and never printed.
                                                $canPrint = $order->payment_status === 'paid'
                                                    && $order->stickers->isNotEmpty()
                                                    && $order->stickers->count() === (int) $order->quantity
                                                    && $order->stickers->every(
                                                        fn ($sticker) => $sticker->isReadyForFirstPrint()
                                                    );
                                            @endphp

                                            <tr>

                                                {{-- Serial --}}
                                                <td class="ps-3">
                                                    {{ $orders->firstItem() + $loop->index }}
                                                </td>

                                                {{-- Order Number --}}
                                                <td>
                                                    <div class="fw-medium">
                                                        {{ $order->order_number }}
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        {{ $order->stickers_count ?? 0 }} stickers
                                                    </small>
                                                </td>

                                                {{-- Member --}}
                                                <td>
                                                    <div class="fw-medium">
                                                        {{ $order->user?->full_name ?? 'N/A' }}
                                                    </div>

                                                    <small class="text-body-secondary d-block">
                                                        Membership:
                                                        {{ $order->user?->membership_number ?? 'N/A' }}
                                                    </small>

                                                    {{-- @if ($order->user?->mobile)
                                                        <small class="text-body-secondary">
                                                            <i class="bi bi-telephone me-1"></i>
                                                            {{ $order->user->mobile }}
                                                        </small>
                                                    @endif --}}
                                                </td>

                                                {{-- Quantity --}}
                                                <td class="text-center">
                                                    {{ number_format((int) $order->quantity) }}
                                                </td>

                                                {{-- Total --}}
                                                <td class="text-end fw-medium text-nowrap">
                                                    ৳{{ number_format((float) $order->total_amount, 2) }}
                                                </td>

                                                {{-- Payment Status --}}
                                                <td class="text-center">
                                                    <span class="badge text-bg-{{ $paymentStatusClass }}">
                                                        {{ str($order->payment_status)->replace('_', ' ')->title() }}
                                                    </span>
                                                </td>

                                                {{-- Order Status --}}
                                                <td class="text-center">
                                                    <span class="badge text-bg-{{ $orderStatusClass }}">
                                                        {{ str($order->status)->replace('_', ' ')->title() }}
                                                    </span>
                                                </td>

                                                {{-- Date --}}
                                                <td class="text-nowrap">
                                                    <div>
                                                        {{ $order->created_at?->format('d M Y') ?? '—' }}
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        {{ $order->created_at?->format('h:i A') ?? '' }}
                                                    </small>
                                                </td>

                                                {{-- Actions --}}
                                                <td class="text-end pe-3 align-middle">
                                                    <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap"
                                                         role="group"
                                                         aria-label="Order actions">

                                                        {{-- View Order --}}
                                                        <a href="{{ route('admin.vakalatnama.show', $order) }}"
                                                           class="btn btn-sm btn-outline-primary member-action-btn"
                                                           aria-label="View order {{ $order->order_number }}"
                                                           title="View">
                                                            <i class="bi bi-eye"></i>
                                                        </a>

                                                        {{-- Record Payment --}}
                                                        @if ($canRecordPayment)
                                                            <button type="button"
                                                                    class="btn btn-sm btn-outline-success member-action-btn js-open-sticker-payment"
                                                                    data-pay-url="{{ route('admin.vakalatnama.pay', $order) }}"
                                                                    data-order-number="{{ $order->order_number }}"
                                                                    data-user-name="{{ $order->user?->full_name ?? 'N/A' }}"
                                                                    data-amount="{{ number_format((float) $order->total_amount, 2, '.', '') }}"
                                                                    aria-label="Record payment for order {{ $order->order_number }}"
                                                                    title="Record Payment">
                                                                <i class="bi bi-cash-coin"></i>
                                                            </button>
                                                        @endif

                                                        {{-- Print All Stickers (first print only) --}}
                                                        @if (auth()->user()->hasPermission('vakalatnama.print'))
                                                            @if ($canPrint)
                                                                <form action="{{ route('admin.vakalatnama.print', $order) }}"
                                                                    method="POST"
                                                                    target="_blank"
                                                                    class="d-inline-flex m-0 js-confirm"
                                                                    data-confirm="Print all {{ $order->quantity }} sticker(s)? This can only be done once."
                                                                    data-confirm-title="Confirm Sticker Printing"
                                                                    data-confirm-button="Yes, Print"
                                                                    data-confirm-color="info"
                                                                    data-confirm-icon="bi-printer-fill"
                                                                    data-confirm-icon-color="text-info">

                                                                    @csrf

                                                                    <button type="submit"
                                                                            class="btn btn-sm btn-outline-dark member-action-btn"
                                                                            aria-label="Print stickers for order {{ $order->order_number }}"
                                                                            title="Print All {{ $order->quantity }} Sticker(s)">

                                                                        <i class="bi bi-printer"></i>

                                                                    </button>
                                                                </form>

                                                            @elseif ($order->payment_status === 'paid')
                                                                <button type="button"
                                                                        class="btn btn-sm btn-outline-secondary member-action-btn"
                                                                        disabled
                                                                        title="Already printed or not ready for printing">

                                                                    <i class="bi bi-printer-fill"></i>
                                                                </button>
                                                            @endif
                                                        @endif

                                                    </div>
                                                </td>

                                            </tr>

                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-5">
                                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No sticker orders found
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        Try changing your search or filters.
                                                    </small>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                        </div>

                        {{-- Reusable Pagination --}}
                        @include('layouts.partials.__pagination', [
                            'items' => $orders,
                            'label' => 'orders',
                        ])

                    </div>
                </div>
            </div>

        </div>
    </div>


    {{-- =========================================================
         ADMIN VAKALATNAMA STICKER PAYMENT MODAL
    ========================================================= --}}

    <div class="modal fade"
         id="stickerPaymentModal"
         tabindex="-1"
         aria-labelledby="stickerPaymentModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <form action="#"
                      method="POST"
                      enctype="multipart/form-data"
                      id="stickerPaymentForm">

                    @csrf

                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title mb-0" id="stickerPaymentModalLabel">
                                <i class="bi bi-cash-coin me-1"></i>
                                Record Sticker Payment
                            </h5>

                            <small class="text-muted">
                                Record payment on behalf of a member.
                            </small>
                        </div>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Order Number</label>

                                <input type="text"
                                       id="sticker_order_number"
                                       class="form-control"
                                       readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Member Name</label>

                                <input type="text"
                                       id="sticker_user_name"
                                       class="form-control"
                                       readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Total Amount</label>

                                <div class="input-group">
                                    <span class="input-group-text">৳</span>

                                    <input type="number"
                                           id="sticker_payment_amount"
                                           class="form-control"
                                           readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Payment Gateway
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="payment_gateway_id"
                                        id="sticker_payment_gateway"
                                        class="form-select"
                                        required>

                                    <option value="">Select Payment Gateway</option>

                                    @foreach ($paymentGateways as $gateway)
                                        <option value="{{ $gateway->id }}"
                                                data-type="{{ $gateway->type }}">
                                            {{ $gateway->name }}

                                            @if ($gateway->account_number)
                                                - {{ $gateway->account_number }}
                                            @endif
                                        </option>
                                    @endforeach

                                </select>

                                @if ($paymentGateways->isEmpty())
                                    <small class="text-danger">
                                        No active payment gateway available.
                                    </small>
                                @endif
                            </div>

                            <div class="col-md-6" id="stickerSenderField">
                                <label class="form-label">
                                    Sender Mobile / Account
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="sender_mobile"
                                       id="sticker_sender_mobile"
                                       class="form-control"
                                       maxlength="100"
                                       placeholder="Enter sender mobile or account">
                            </div>

                            <div class="col-md-6" id="stickerTrxField">
                                <label class="form-label">
                                    Transaction ID
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="trx_id"
                                       id="sticker_trx_id"
                                       class="form-control"
                                       minlength="4"
                                       maxlength="150"
                                       pattern="[A-Za-z0-9_-]+"
                                       placeholder="Enter transaction ID">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Payment Receipt</label>

                                <input type="file"
                                       name="receipt"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.pdf">

                                <small class="text-muted">
                                    JPG, JPEG, PNG or PDF. Maximum 5 MB.
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Remarks</label>

                                <textarea name="remarks"
                                          class="form-control"
                                          rows="2"
                                          maxlength="1000"
                                          placeholder="Optional payment remarks"></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>
                            Cancel
                        </button>

                        <button type="submit"
                                class="btn btn-success"
                                id="submitStickerPayment"
                                @disabled($paymentGateways->isEmpty())>
                            <i class="bi bi-check-circle me-1"></i>
                            Submit Payment
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------------------------------------------------------
     | Print forms: confirm once, then lock the button
     | (first print only - prevents double click / double print)
     --------------------------------------------------------- */
    document.querySelectorAll('.js-sticker-print-form').forEach(function (printForm) {
        printForm.addEventListener('submit', function (event) {
            const message = printForm.dataset.confirm;

            if (message && !window.confirm(message)) {
                event.preventDefault();
                return;
            }

            const btn = printForm.querySelector('button[type="submit"]');

            // Small delay so the submit goes through before disabling.
            setTimeout(function () {
                btn.disabled = true;
                btn.title = 'Already printed';
                btn.className = 'btn btn-sm btn-outline-secondary member-action-btn';
                btn.innerHTML = '<i class="bi bi-printer-fill"></i>';
            }, 50);
        });
    });

    /* ---------------------------------------------------------
     | Payment modal
     --------------------------------------------------------- */
    const modalElement = document.getElementById('stickerPaymentModal');
    const form = document.getElementById('stickerPaymentForm');

    if (!modalElement || !form) {
        return;
    }

    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap JavaScript is not loaded.');
        return;
    }

    const paymentModal = bootstrap.Modal.getOrCreateInstance(modalElement);

    const orderNumberInput = document.getElementById('sticker_order_number');
    const userNameInput = document.getElementById('sticker_user_name');
    const amountInput = document.getElementById('sticker_payment_amount');

    const gatewayInput = document.getElementById('sticker_payment_gateway');

    const senderField = document.getElementById('stickerSenderField');
    const trxField = document.getElementById('stickerTrxField');

    const senderInput = document.getElementById('sticker_sender_mobile');
    const trxInput = document.getElementById('sticker_trx_id');

    const submitButton = document.getElementById('submitStickerPayment');

    const initialSubmitDisabled = {{ $paymentGateways->isEmpty() ? 'true' : 'false' }};

    const submitHtml =
        '<i class="bi bi-check-circle me-1"></i> Submit Payment';

    function toggleCashFields() {
        const selectedOption = gatewayInput.options[gatewayInput.selectedIndex];
        const isCash = selectedOption?.dataset.type === 'cash';

        senderField.classList.toggle('d-none', isCash);
        trxField.classList.toggle('d-none', isCash);

        senderInput.required = !isCash;
        trxInput.required = !isCash;

        if (isCash) {
            senderInput.value = '';
            trxInput.value = '';
        }
    }

    gatewayInput.addEventListener('change', toggleCashFields);

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.js-open-sticker-payment');

        if (!button) {
            return;
        }

        form.reset();

        form.action = button.dataset.payUrl || '#';

        orderNumberInput.value = button.dataset.orderNumber || '';
        userNameInput.value = button.dataset.userName || '';
        amountInput.value = button.dataset.amount || '';

        submitButton.disabled = initialSubmitDisabled;
        submitButton.innerHTML = submitHtml;

        toggleCashFields();

        paymentModal.show();
    });

    form.addEventListener('submit', function (event) {
        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }

        if (
            submitButton.disabled
            || form.action === '#'
            || !form.action
        ) {
            event.preventDefault();
            return;
        }

        submitButton.disabled = true;

        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';
    });

    modalElement.addEventListener('hidden.bs.modal', function () {
        form.reset();
        form.action = '#';

        toggleCashFields();

        submitButton.disabled = initialSubmitDisabled;
        submitButton.innerHTML = submitHtml;
    });

});
</script>
@endpush