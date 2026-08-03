@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fa fa-credit-card"></i> Online EMI Payment</h4>
                </div>

                <div class="card-body">
                    <table class="table table-bordered mb-4">
                        <tr><th width="35%">Loan No</th><td>{{ $loan->loan_no }}</td></tr>
                        <tr><th>Customer</th><td>{{ $loan->customer->customer_name }}</td></tr>
                        <tr><th>Mobile</th><td>{{ $loan->customer->mobile }}</td></tr>
                        <tr>
                            <th>Amount</th>
                            <td>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text">₹</span>
                                    <input
                                        id="payment-amount"
                                        type="number"
                                        class="form-control"
                                        value="{{ number_format($amount, 2, '.', '') }}"
                                        min="1"
                                        max="{{ number_format($outstanding, 2, '.', '') }}"
                                        step="0.01"
                                        required>
                                </div>
                                <div class="form-text">Outstanding balance: ₹ {{ number_format($outstanding, 2) }}</div>
                            </td>
                        </tr>
                    </table>

                    <div id="payment-error" class="alert alert-danger d-none" role="alert"></div>

                    <div class="text-center">
                        <button id="rzp-button" class="btn btn-primary btn-lg">
                            <i class="fa fa-credit-card"></i> Pay Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="payment-form" method="POST" action="{{ route('razorpay.verify') }}">
    @csrf
    <input type="hidden" name="loan_id" value="{{ $loan->id }}">
    <input type="hidden" name="amount" id="verified-amount">
    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
</form>

@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const payButton = document.getElementById('rzp-button');
const amountInput = document.getElementById('payment-amount');
const errorBox = document.getElementById('payment-error');
const maximumAmount = Number(amountInput.max);

function showError(message) {
    errorBox.textContent = message;
    errorBox.classList.remove('d-none');
}

payButton.addEventListener('click', async function () {
    const amount = Number(amountInput.value);
    errorBox.classList.add('d-none');

    if (!Number.isFinite(amount) || amount < 1 || amount > maximumAmount) {
        showError(`Enter an amount between ₹1.00 and ₹${maximumAmount.toFixed(2)}.`);
        return;
    }

    payButton.disabled = true;
    payButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Preparing payment…';

    try {
        const response = await fetch('{{ route('razorpay.create-order') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({loan_id: {{ $loan->id }}, amount: amount}),
        });
        const order = await response.json();

        if (!response.ok) {
            throw new Error(order.message || 'Unable to create the payment order.');
        }

        const checkout = new Razorpay({
            key: order.key,
            amount: Math.round(Number(order.amount) * 100),
            currency: order.currency,
            name: order.company,
            description: `EMI payment for ${order.loan_no}`,
            order_id: order.order_id,
            prefill: {name: order.customer_name, contact: order.mobile, email: order.email},
            theme: {color: '#0B4EA2'},
            handler: function (payment) {
                document.getElementById('verified-amount').value = order.amount;
                document.getElementById('razorpay_order_id').value = payment.razorpay_order_id;
                document.getElementById('razorpay_payment_id').value = payment.razorpay_payment_id;
                document.getElementById('razorpay_signature').value = payment.razorpay_signature;
                document.getElementById('payment-form').submit();
            },
            modal: {ondismiss: resetButton},
        });

        checkout.open();
    } catch (error) {
        showError(error.message || 'Unable to start the payment. Please try again.');
        resetButton();
    }
});

function resetButton() {
    payButton.disabled = false;
    payButton.innerHTML = '<i class="fa fa-credit-card"></i> Pay Now';
}
</script>
@endpush
