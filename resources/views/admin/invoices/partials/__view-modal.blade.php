
<div class="modal fade"
     id="invoiceViewModal{{ $invoice->id }}"
     tabindex="-1"
     aria-labelledby="invoiceViewModalLabel{{ $invoice->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1"
                        id="invoiceViewModalLabel{{ $invoice->id }}">
                        Invoice Details
                    </h5>

                    <small class="text-muted">
                        {{ $invoice->invoice_number }}
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body">

                {{-- Member and Invoice Information --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <div class="card h-100 mb-0">
                            <div class="card-header">
                                <strong>
                                    <i class="bi bi-person me-1"></i>
                                    Member Information
                                </strong>
                            </div>

                            <div class="card-body">

                                <div class="mb-2">
                                    <strong>Name:</strong>
                                    {{ $invoice->user->full_name ?? 'N/A' }}
                                </div>

                                <div class="mb-2">
                                    <strong>Membership Number:</strong>
                                    {{ $invoice->user->membership_number ?? 'N/A' }}
                                </div>

                                <div class="mb-2">
                                    <strong>Mobile:</strong>
                                    {{ $invoice->user->mobile ?? 'N/A' }}
                                </div>

                                <div>
                                    <strong>Email:</strong>
                                    {{ $invoice->user->email ?? 'N/A' }}
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 mb-0">
                            <div class="card-header">
                                <strong>
                                    <i class="bi bi-receipt me-1"></i>
                                    Invoice Information
                                </strong>
                            </div>

                            <div class="card-body">

                                <div class="mb-2">
                                    <strong>Invoice Number:</strong>
                                    {{ $invoice->invoice_number }}
                                </div>

                                <div class="mb-2">
                                    <strong>Invoice Type:</strong>
                                    {{ str($invoice->invoice_type)->replace('_', ' ')->title() }}
                                </div>

                                <div class="mb-2">
                                    <strong>Billing Cycle:</strong>
                                    {{ $invoice->cycle_key ?? '—' }}
                                </div>

                                <div class="mb-2">
                                    <strong>Issue Date:</strong>
                                    {{ $invoice->created_at?->format('d M Y') ?? '—' }}
                                </div>

                                <div>
                                    <strong>Status:</strong>

                                    @php
                                        $statusClass = match($invoice->status) {
                                            'paid' => 'success',
                                            'pending' => 'warning',
                                            'processing' => 'info',
                                            'overdue' => 'danger',
                                            'cancelled' => 'secondary',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ str($invoice->status)->replace('_', ' ')->title() }}
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                {{-- Invoice Items --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">
                        Invoice Items
                    </h6>

                    <span class="badge bg-primary">
                        {{ $invoice->items->count() }} Items
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th width="45">#</th>
                                <th>Fee / Item</th>
                                <th>Description</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Unit Amount</th>
                                <th class="text-end">Total Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($invoice->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>
                                            {{ $item->title ?? str($item->fee_key ?? '')->replace('_', ' ')->title() }}
                                        </strong>

                                    </td>

                                    <td>
                                        {{ $item->description ?: '—' }}
                                    </td>

                                    <td class="text-center">
                                        {{ number_format((float) ($item->quantity ?? 1), 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format((float) $item->unit_amount, 2) }}
                                    </td>

                                    <td class="text-end">
                                        <strong>
                                            {{ number_format((float) $item->amount, 2) }}
                                        </strong>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="text-center text-muted py-4">
                                        No invoice items found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-end">
                                    Invoice Total
                                </th>

                                <th class="text-end">
                                    {{ number_format((float) $invoice->amount, 2) }}
                                </th>
                            </tr>
                        </tfoot>

                    </table>
                </div>

                {{-- Notes --}}
                @if($invoice->notes)
                    <div class="alert alert-light border mb-0">
                        <strong>
                            <i class="bi bi-info-circle me-1"></i>
                            Invoice Notes:
                        </strong>

                        {{ $invoice->notes }}
                    </div>
                @endif

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
