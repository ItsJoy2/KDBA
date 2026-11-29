
@extends('layouts.app')

@section('title', 'Sticker Order Details')

@section('content')
    @php
        $user = auth()->user();

        $paymentClass = match ($order->payment_status) {
            'paid' => 'success',
            'pending' => 'info',
            'rejected' => 'danger',
            'unpaid' => 'warning',
            default => 'secondary',
        };

        $orderClass = match ($order->status) {
            'completed', 'approved', 'paid' => 'success',
            'processing' => 'info',
            'pending' => 'warning',
            'rejected', 'cancelled' => 'danger',
            default => 'secondary',
        };

        $stickerCount = $order->stickers->count();

        $printedCount = $order->stickers->filter(
            fn ($sticker) => (int) $sticker->print_count > 0
        )->count();

        $allPrinted = $stickerCount > 0
            && $printedCount === $stickerCount;

        $canPrint = $order->payment_status === 'paid'
            && $stickerCount > 0
            && $stickerCount === (int) $order->quantity
            && $order->stickers->every(
                fn ($sticker) => $sticker->isReadyForFirstPrint()
            );

        $isPaid = $order->payment_status === 'paid';

        $steps = [
            [
                'label' => 'Order Placed',
                'icon' => 'bi-bag-check',
                'done' => true,
                'time' => $order->created_at,
            ],
            [
                'label' => 'Payment Approved',
                'icon' => 'bi-cash-coin',
                'done' => $isPaid,
                'time' => $isPaid ? $order->approved_at : null,
            ],
            [
                'label' => 'Stickers Printed',
                'icon' => 'bi-printer',
                'done' => $allPrinted,
                'time' => $allPrinted ? $order->stickers->max('printed_at') : null,
            ],
        ];
    @endphp

    {{-- Page Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Sticker Order Details</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.vakalatnama.index') }}">
                                    Sticker Orders
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                {{ $order->order_number }}
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            @include('components.global-feedback')

            {{-- Order Header --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="text-body-secondary small mb-1">
                                Order Number
                            </div>

                            <h4 class="fw-bold mb-2">
                                {{ $order->order_number }}
                            </h4>

                            <span class="badge text-bg-{{ $paymentClass }}">
                                Payment:
                                {{ str($order->payment_status)->replace('_', ' ')->title() }}
                            </span>

                            <span class="badge text-bg-{{ $orderClass }}">
                                Order:
                                {{ str($order->status)->replace('_', ' ')->title() }}
                            </span>

                            <span class="text-body-secondary small ms-2">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $order->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('admin.vakalatnama.index') }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Back
                            </a>

                            {{-- First Print --}}
                            @if ($user->hasPermission('vakalatnama.print'))

                                @if ($canPrint)
                                    <form action="{{ route('admin.vakalatnama.print', $order) }}"
                                          method="POST"
                                          target="_blank"
                                          class="d-inline-flex m-0 js-sticker-print-form"
                                          data-confirm="Print all {{ $order->quantity }} sticker(s)? This can only be done once.">

                                        @csrf

                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-printer me-1"></i>
                                            Print All Stickers
                                        </button>
                                    </form>

                                @elseif ($isPaid)
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            disabled>
                                        <i class="bi bi-printer-fill me-1"></i>
                                        {{ $allPrinted ? 'Already Printed' : 'Not Ready' }}
                                    </button>
                                @endif

                            @endif

                        </div>
                    </div>

                    {{-- Progress --}}
                    <hr class="my-4">
                    


            {{-- Summary Cards --}}
            <div class="row g-3 mb-4">

                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-body-secondary small mb-1">Quantity</div>
                                <h4 class="fw-bold mb-0">
                                    {{ number_format((int) $order->quantity) }}
                                </h4>
                            </div>
                            <i class="bi bi-stickies text-primary fs-2"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-body-secondary small mb-1">Unit Price</div>
                                <h4 class="fw-bold mb-0">
                                    ৳{{ number_format((float) $order->unit_price, 2) }}
                                </h4>
                            </div>
                            <i class="bi bi-tag text-info fs-2"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-body-secondary small mb-1">Total Amount</div>
                                <h4 class="fw-bold text-success mb-0">
                                    ৳{{ number_format((float) $order->total_amount, 2) }}
                                </h4>
                            </div>
                            <i class="bi bi-cash-stack text-success fs-2"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-body-secondary small mb-1">Printed</div>
                                <h4 class="fw-bold mb-0">
                                    {{ $printedCount }} / {{ $stickerCount }}
                                </h4>
                            </div>
                            <i class="bi bi-printer text-warning fs-2"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">

                {{-- Sticker Records --}}
                <div class="col-lg-8">

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                Sticker Records
                            </h3>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">

                                    <thead>
                                        <tr>
                                            <th class="ps-3">Record No.</th>
                                            <th>Status</th>
                                            <th class="text-center">Print Count</th>
                                            <th>Last Printed</th>
                                            <th class="text-end pe-3">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($order->stickers as $sticker)
                                            @php
                                                $isPrinted = (int) $sticker->print_count > 0;

                                                $stickerClass = $isPrinted
                                                    ? 'success'
                                                    : (in_array($sticker->status, ['issued', 'ready'], true)
                                                        ? 'info'
                                                        : 'secondary');

                                                $stickerLabel = $isPrinted
                                                    ? 'Printed'
                                                    : (in_array($sticker->status, ['issued', 'ready'], true)
                                                        ? 'Ready to print'
                                                        : ucfirst($sticker->status));
                                            @endphp

                                            <tr>
                                                <td class="ps-3 fw-medium">
                                                    {{ $sticker->record_number }}
                                                </td>

                                                <td>
                                                    <span class="badge text-bg-{{ $stickerClass }}">
                                                        {{ $stickerLabel }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    {{ (int) $sticker->print_count }}
                                                </td>

                                                <td class="text-nowrap">
                                                    @if ($sticker->printed_at)
                                                        <div>
                                                            {{ $sticker->printed_at->format('d M Y') }}
                                                        </div>
                                                        <small class="text-body-secondary">
                                                            {{ $sticker->printed_at->format('h:i A') }}
                                                        </small>
                                                    @else
                                                        <span class="text-body-secondary">
                                                            Not printed
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="text-end pe-3">
                                                    <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap">

                                                        {{-- Reprint --}}
                                                        {{-- @if ($isPaid && $isPrinted && $user->hasPermission('vakalatnama.reprint'))
                                                            <form method="POST"
                                                                  action="{{ route('admin.vakalatnama.reprint', $sticker) }}"
                                                                  class="d-inline-flex m-0 js-confirm-form"
                                                                  data-confirm="Reprint sticker {{ $sticker->record_number }}?">

                                                                @csrf

                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-warning"
                                                                        title="Reprint">
                                                                    <i class="bi bi-arrow-repeat"></i>
                                                                    Reprint
                                                                </button>
                                                            </form>
                                                        @endif --}}

                                                        @if ($isPrinted && $user->hasPermission('vakalatnama.view'))
                                                            <button type="button"
                                                                    class="btn btn-sm btn-outline-secondary"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#print-history-{{ $sticker->id }}"
                                                                    aria-expanded="false"
                                                                    aria-controls="print-history-{{ $sticker->id }}"
                                                                    title="View Print History">
                                                                <i class="bi bi-clock-history"></i>
                                                                History
                                                            </button>
                                                        @endif

                                                    </div>
                                                </td>
                                            </tr>

                                            {{-- Inline Print History --}}
                                            @if ($isPrinted && $user->hasPermission('vakalatnama.view'))
                                                <tr class="bg-body-tertiary">
                                                    <td colspan="5" class="p-0">
                                                        <div class="collapse"
                                                             id="print-history-{{ $sticker->id }}">

                                                            <div class="p-3 border-top">
                                                                <h6 class="fw-semibold mb-3">
                                                                    <i class="bi bi-clock-history me-1"></i>
                                                                    Print History -
                                                                    Sticker #{{ $loop->iteration }}
                                                                </h6>

                                                                @if ($sticker->printLogs->isNotEmpty())
                                                                    <div class="table-responsive">
                                                                        <table class="table table-sm table-bordered bg-body mb-0">
                                                                            <thead class="table-light">
                                                                                <tr>
                                                                                    <th width="50">#</th>
                                                                                    <th>Printed By</th>
                                                                                    <th>Print Type</th>
                                                                                    <th>Printed At</th>
                                                                                </tr>
                                                                            </thead>

                                                                            <tbody>
                                                                                @foreach ($sticker->printLogs as $log)
                                                                                    <tr>
                                                                                        <td>{{ $loop->iteration }}</td>

                                                                                        <td>
                                                                                            {{ $log->printer?->full_name ?? 'Unknown' }}
                                                                                        </td>

                                                                                        <td>
                                                                                            <span class="badge text-bg-secondary">
                                                                                                {{ str($log->print_type)->replace('_', ' ')->title() }}
                                                                                            </span>
                                                                                        </td>

                                                                                        <td class="text-nowrap">
                                                                                            {{ $log->printed_at
                                                                                                ? \Carbon\Carbon::parse($log->printed_at)->format('d M Y, h:i A')
                                                                                                : 'N/A' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @else
                                                                    <div class="alert alert-light border mb-0">
                                                                        <i class="bi bi-info-circle me-1"></i>
                                                                        No print history logs available for this sticker.
                                                                    </div>
                                                                @endif

                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif

                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5">
                                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No sticker records found
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        Stickers are issued after the payment is approved.
                                                    </small>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Side Panel --}}
                <div class="col-lg-4">

                    {{-- Member --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                <i class="bi bi-person me-1"></i>
                                Member
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="fw-semibold fs-6 mb-1">
                                {{ $order->user?->full_name ?? 'N/A' }}
                            </div>

                            <div class="small text-body-secondary mb-1">
                                <i class="bi bi-card-text me-1"></i>
                                Membership:
                                {{ $order->user?->membership_number ?? 'N/A' }}
                            </div>

                            @if ($order->user?->mobile)
                                <div class="small text-body-secondary mb-1">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $order->user->mobile }}
                                </div>
                            @endif

                            @if ($order->user?->email)
                                <div class="small text-body-secondary">
                                    <i class="bi bi-envelope me-1"></i>
                                    {{ $order->user->email }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Payment --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                <i class="bi bi-credit-card me-1"></i>
                                Payment Information
                            </h3>
                        </div>

                        <div class="card-body">
                            @if ($order->transaction)
                                @php
                                    $trxClass = match ($order->transaction->status) {
                                        'approved' => 'success',
                                        'pending', 'processing' => 'warning',
                                        'rejected', 'cancelled', 'expired' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp

                                <dl class="row mb-0 small">
                                    <dt class="col-5 text-body-secondary fw-normal">
                                        Transaction
                                    </dt>
                                    <dd class="col-7 fw-medium text-break">
                                        {{ $order->transaction->trx_id ?: 'N/A' }}
                                    </dd>

                                    <dt class="col-5 text-body-secondary fw-normal">
                                        Gateway
                                    </dt>
                                    <dd class="col-7">
                                        {{ $order->transaction->paymentGateway?->name ?? 'N/A' }}
                                    </dd>

                                    <dt class="col-5 text-body-secondary fw-normal">
                                        Amount
                                    </dt>
                                    <dd class="col-7 fw-medium">
                                        ৳{{ number_format((float) $order->transaction->amount, 2) }}
                                    </dd>

                                    <dt class="col-5 text-body-secondary fw-normal">
                                        Status
                                    </dt>
                                    <dd class="col-7 mb-0">
                                        <span class="badge text-bg-{{ $trxClass }}">
                                            {{ ucfirst($order->transaction->status) }}
                                        </span>
                                    </dd>
                                </dl>
                            @else
                                <div class="text-center text-body-secondary py-3">
                                    <i class="bi bi-wallet2 fs-3 d-block mb-2"></i>
                                    No payment recorded yet.
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Order History --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                <i class="bi bi-clock-history me-1"></i>
                                Order History
                            </h3>
                        </div>

                        <div class="card-body">
                            <dl class="row mb-0 small">
                                <dt class="col-5 text-body-secondary fw-normal">
                                    Created by
                                </dt>
                                <dd class="col-7">
                                    {{ $order->creator?->full_name ?? 'N/A' }}
                                </dd>

                                <dt class="col-5 text-body-secondary fw-normal">
                                    Approved by
                                </dt>
                                <dd class="col-7">
                                    {{ $order->approver?->full_name ?? '—' }}
                                </dd>

                                <dt class="col-5 text-body-secondary fw-normal">
                                    Approved at
                                </dt>
                                <dd class="col-7 mb-0">
                                    {{ $order->approved_at?->format('d M Y, h:i A') ?? '—' }}
                                </dd>
                            </dl>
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

    // Generic confirmation (reprint).
    document.querySelectorAll('.js-confirm-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.dataset.confirm;

            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // First print confirmation.
    document.querySelectorAll('.js-sticker-print-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.dataset.confirm;

            if (message && !window.confirm(message)) {
                event.preventDefault();
                return;
            }

            const button = form.querySelector('button[type="submit"]');

            if (button) {
                button.disabled = true;
                button.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1"></span> Preparing...';
            }
        });
    });

});
</script>
@endpush
