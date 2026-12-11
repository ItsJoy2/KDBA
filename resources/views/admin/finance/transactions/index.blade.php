
@extends('layouts.app')

@section('title', ' All Transactions')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h4 class="mb-0"> Financial Transactions</h4>

        @if(auth()->user()->hasPermission('transactions.create'))
            <a href="{{ route('admin.transactions.manual.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Income / Expense
            </a>
        @endif
    </div>

    @include('components.global-feedback')

    <div class="card mb-3">

        <div class="card-body">

            <form method="GET" action="{{ route('admin.finance.transactions.index') }}">

                {{-- Filter Section --}}
                <div class="row g-3 align-items-end">

                    {{-- Type --}}
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label for="type" class="form-label fw-semibold">
                            Transaction Type
                        </label>

                        <select name="type" id="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="income" @selected(request('type') === 'income')>
                                Income
                            </option>
                            <option value="expense" @selected(request('type') === 'expense')>
                                Expense
                            </option>
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label for="status" class="form-label fw-semibold">
                            Payment Status
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>

                            @foreach(['pending', 'approved', 'rejected'] as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Category --}}
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label for="category_id" class="form-label fw-semibold">
                            Category
                        </label>

                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">All Categories</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(request('category_id') == $category->id)>
                                    {{ $category->name }} ({{ ucfirst($category->type) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date From --}}
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label for="date_from" class="form-label fw-semibold">
                            Date From
                        </label>

                        <input
                            type="date"
                            name="date_from"
                            id="date_from"
                            class="form-control"
                            value="{{ request('date_from') }}"
                        >
                    </div>

                    {{-- Date To --}}
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label for="date_to" class="form-label fw-semibold">
                            Date To
                        </label>

                        <input
                            type="date"
                            name="date_to"
                            id="date_to"
                            class="form-control"
                            value="{{ request('date_to') }}"
                        >
                    </div>

                    {{-- Filter Actions --}}
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="bi bi-funnel me-1"></i>
                                Filter
                            </button>

                            <a href="{{ route('admin.finance.transactions.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset Filters">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>

                        </div>
                    </div>

                </div>

                {{-- Export Actions --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">

                    <div>
                        <span class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Export financial records using the selected filters.
                        </span>
                    </div>

                    <div class="dropdown">

                        <button
                            class="btn btn-success dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            <i class="bi bi-download me-1"></i>
                            Export Report
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                            <li>
                                <a class="dropdown-item"
                                href="{{ route('admin.finance.transactions.export.csv', request()->query()) }}">

                                    <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>
                                    Export as CSV
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item"
                                href="{{ route('admin.finance.transactions.export.pdf', request()->query()) }}"
                                target="_blank">

                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                    Export as PDF
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Note</th>
                            <th>Category</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th>Recorded By</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $transactions->firstItem() + $loop->index }}</td>

                                <td>
                                    {{ $transaction->created_at?->format('d M Y, h:i A') }}
                                </td>

                                {{-- <td>
                                    @if($transaction->invoice)
                                        <strong>{{ $transaction->user?->full_name ?? 'Unknown User' }}</strong>
                                        <div class="small text-muted">
                                            {{ $transaction->invoice->invoice_number }}
                                        </div>
                                    @elseif($transaction->order)
                                        <strong>{{ $transaction->order->user?->full_name ?? 'Unknown User' }}</strong>
                                        <div class="small text-muted">
                                            {{ $transaction->order->order_number }}
                                        </div>
                                    @else
                                        <code>{{ $transaction->trx_id }}</code>
                                    @endif
                                </td> --}}

                                <td>
                                    @php
                                        $note = trim($transaction->note ?? '');
                                        $length = mb_strlen($note);
                                    @endphp

                                    @if($length > 20)
                                        <span>{{ mb_substr($note, 0, 14) }}...{{ mb_substr($note, -3) }}</span>

                                        <button type="button"
                                                class="btn btn-sm btn-link text-primary p-0 ms-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#noteModal"
                                                data-note="{{ $note }}"
                                                title="View full note">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    @else
                                        {{ $note ?: '—' }}
                                    @endif
                                </td>

                                <td>
                                    @if($transaction->category)
                                        <span class="badge {{ $transaction->category->type === 'income' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $transaction->category->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">Uncategorized</span>
                                    @endif
                                </td>

                                <td class="text-end fw-semibold">
                                    ৳{{ number_format((float) $transaction->amount, 2) }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($transaction->status) {
                                            'approved' => 'success',
                                            'pending' => 'warning',
                                            'rejected' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if($transaction->recordedBy)
                                        <strong>{{ $transaction->recordedBy->full_name }}</strong>
                                        <div class="small text-muted">
                                            {{ $transaction->recordedBy->roles->pluck('name')->join(', ') ?: 'User' }}
                                        </div>
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#transactionModal-{{ $transaction->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No transactions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('layouts.partials.__pagination', ['items' => $transactions])
        </div>
    </div>
</div>

@include('admin.finance.transactions.partials.__form')
@include('admin.finance.transactions.partials.__view')


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const noteModal = document.getElementById('noteModal');
    const fullNoteContent = document.getElementById('fullNoteContent');

    if (!noteModal || !fullNoteContent) return;

    noteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        fullNoteContent.textContent = button?.getAttribute('data-note') || '';
    });
});
</script>
@endpush

@endsection
