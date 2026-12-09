@extends('cms.main')

@section('title', 'Event Payment | Khagrachari District Bar Association')
@section('view', 'events')

@section('content')

<header class="page-head">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
      <li class="breadcrumb-item active" aria-current="page">Payment</li>
    </ol></nav>
    <h1>Registration payment</h1>
    <p>{{ $registration->event->title }}</p>
  </div>
</header>

<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">

        @if ($errors->any())
          <div class="alert alert-danger mb-4">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if ($registration->rejection_reason)
          <div class="alert alert-warning mb-4">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Your previous payment was rejected: {{ $registration->rejection_reason }}
            Please submit the payment again.
          </div>
        @endif

        <div class="reg-summary">
          <b>{{ $registration->full_name }}</b>
          <div><i class="bi bi-person-badge"></i> Membership: {{ $registration->membership_id }}</div>
          <div><i class="bi bi-hash"></i> Ref: {{ $registration->registration_no }}</div>
          <div><i class="bi bi-calendar3"></i> {{ $registration->event->starts_at->format('j F Y, g:i A') }}</div>
          <div class="mt-1"><i class="bi bi-cash-coin"></i> Amount to pay:
            <b class="d-inline">৳{{ number_format($registration->fee_amount, 2) }}</b>
          </div>
        </div>

        <form method="POST"
              action="{{ route('events.registrations.payment.submit', $registration->token) }}"
              enctype="multipart/form-data" class="vm">
          @csrf

          <div class="mb-3">
            <label for="pGateway" class="form-label fw-semibold">Payment Gateway <span class="text-danger">*</span></label>
            <select name="payment_gateway_id" id="pGateway" class="form-select" required>
              <option value="">Select gateway</option>
              @foreach ($paymentGateways as $gateway)
                <option value="{{ $gateway->id }}" data-type="{{ $gateway->type }}"
                        @selected(old('payment_gateway_id') == $gateway->id)>
                  {{ $gateway->name }}@if ($gateway->account_number) ({{ $gateway->account_number }})@endif
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Payment Amount</label>
            <div class="input-group">
              <span class="input-group-text">৳</span>
              <input type="text" class="form-control" value="{{ number_format($registration->fee_amount, 2, '.', '') }}" readonly>
            </div>
          </div>

          <div class="mb-3" id="pSenderField">
            <label for="pSender" class="form-label fw-semibold">Sender Account / Mobile <span class="text-danger">*</span></label>
            <input type="text" name="sender_mobile" id="pSender" class="form-control"
                   maxlength="100" autocomplete="off" value="{{ old('sender_mobile') }}" required>
          </div>

          <div class="mb-3" id="pTrxField">
            <label for="pTrx" class="form-label fw-semibold">Transaction ID (TrxID) <span class="text-danger">*</span></label>
            <input type="text" name="trx_id" id="pTrx" class="form-control"
                   minlength="4" maxlength="150" pattern="[A-Za-z0-9_-]+"
                   autocomplete="off" value="{{ old('trx_id') }}" required>
            <small class="text-muted">Only letters, numbers, underscore and hyphen.</small>
          </div>

          <div class="mb-3">
            <label for="pReceipt" class="form-label fw-semibold">Payment Receipt</label>
            <input type="file" name="receipt" id="pReceipt" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
            <small class="text-muted">JPG, JPEG, PNG or PDF. Maximum 5 MB.</small>
          </div>

          <div class="alert alert-warning">
            <i class="bi bi-info-circle me-1"></i>
            Your registration will be confirmed only after an administrator verifies the payment.
          </div>

          <div class="d-flex justify-content-between">
            <a href="{{ route('events.index') }}" class="btn btn-outline-gold">Back</a>
            <button type="submit" class="btn btn-gold"><i class="bi bi-send me-1"></i>Submit Payment</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const gateway = document.getElementById('pGateway');
  const sender  = document.getElementById('pSender');
  const trx     = document.getElementById('pTrx');
  const senderField = document.getElementById('pSenderField');
  const trxField    = document.getElementById('pTrxField');

  function toggle() {
    const opt = gateway.options[gateway.selectedIndex];
    const isCash = opt && opt.dataset.type === 'cash';

    senderField.classList.toggle('d-none', isCash);
    trxField.classList.toggle('d-none', isCash);
    sender.required = !isCash;
    trx.required = !isCash;

    if (isCash) { sender.value = ''; trx.value = ''; }
  }

  gateway.addEventListener('change', toggle);
  toggle();
});
</script>

@endsection