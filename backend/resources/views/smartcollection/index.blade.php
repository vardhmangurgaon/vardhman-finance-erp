Library
/
index.blade.php


@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">
                <i class="fa fa-bolt"></i>
                Smart Collection
            </h3>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('smartcollection.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-10">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control form-control-lg"
                            placeholder="Loan No / Customer Name / Mobile Number"
                            autocomplete="off"
                            autofocus>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fa fa-search"></i>
                            Search
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    @if($loan)

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="card shadow h-100">

                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fa fa-user"></i>
                            Customer & Loan Details
                        </h5>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <tbody>
                                    <tr>
                                        <th width="38%">Customer</th>
                                        <td>{{ $loan->customer?->customer_name ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Mobile</th>
                                        <td>{{ $loan->customer?->mobile ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Loan No.</th>
                                        <td>
                                            <strong>{{ $loan->loan_no }}</strong>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Loan Date</th>
                                        <td>
                                            {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Collection Type</th>
                                        <td>{{ $loan->collection_type ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Loan Status</th>
                                        <td>
                                            @if($loan->status === 'Active')
                                                <span class="badge bg-success">Active</span>
                                            @elseif($loan->status === 'Closed')
                                                <span class="badge bg-secondary">Closed</span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    {{ $loan->status }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="card shadow h-100">

                    <div class="card-header bg-warning">
                        <h5 class="mb-0">
                            <i class="fa fa-chart-line"></i>
                            Collection Summary
                        </h5>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>

                                    <tr>
                                        <th width="38%">Finance Amount</th>
                                        <td>
                                            ₹ {{ number_format((float) $loan->finance_amount, 2) }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>EMI Amount</th>
                                        <td>
                                            ₹ {{ number_format((float) $loan->emi, 2) }}
                                        </td>
                                    </tr>

                                    <tr class="table-danger">
                                        <th>Outstanding</th>
                                        <td>
                                            <strong>
                                                ₹ {{ number_format((float) $outstanding, 2) }}
                                            </strong>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Pending EMI</th>
                                        <td>
                                            <span class="badge bg-danger">
                                                {{ $pendingCount }}
                                            </span>
                                        </td>
                                    </tr>

                                    @if($nextEmi)

                                        <tr>
                                            <th>Next EMI No.</th>
                                            <td>
                                                {{ $nextEmi->emi_no }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Due Date</th>
                                            <td>
                                                {{ $nextEmi->due_date ? $nextEmi->due_date->format('d-m-Y') : '-' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>EMI Balance</th>
                                            <td>
                                                <strong>
                                                    ₹ {{ number_format((float) $nextEmi->balance_amount, 2) }}
                                                </strong>
                                            </td>
                                        </tr>

                                    @else

                                        <tr class="table-success">
                                            <th>EMI Position</th>
                                            <td>
                                                <strong>No pending EMI</strong>
                                            </td>
                                        </tr>

                                    @endif

                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        @if($loan->status !== 'Closed' && (float) $outstanding > 0)

            <div class="card shadow mt-4">

                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">
                        <i class="fa fa-money-bill-wave"></i>
                        Collection Entry
                    </h4>
                </div>

                <div class="card-body">

                    <form
                        method="POST"
                        action="{{ route('smartcollection.store') }}"
                        id="smartCollectionForm">

                        @csrf

                        <input
                            type="hidden"
                            name="loan_id"
                            value="{{ $loan->id }}">

                        <div class="row g-3">

                            <div class="col-md-3">

                                <label class="form-label">
                                    Receipt No.
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $receiptNo }}"
                                    readonly>

                                <small class="text-muted">
                                    Final receipt number is generated while saving.
                                </small>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">
                                    Collection Date
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="collection_date"
                                    class="form-control @error('collection_date') is-invalid @enderror"
                                    value="{{ old('collection_date', now()->format('Y-m-d')) }}"
                                    required>

                                @error('collection_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">
                                    Amount Received
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">₹</span>

                                    <input
                                        type="number"
                                        name="amount"
                                        id="collectionAmount"
                                        class="form-control @error('amount') is-invalid @enderror"
                                        value="{{ old('amount') }}"
                                        min="0.01"
                                        step="0.01"
                                        max="{{ number_format((float) $outstanding, 2, '.', '') }}"
                                        placeholder="Enter Amount"
                                        required>

                                    @error('amount')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <small class="text-muted">
                                    Outstanding: ₹ {{ number_format((float) $outstanding, 2) }}
                                </small>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">
                                    Payment Mode
                                    <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="payment_mode"
                                    id="paymentMode"
                                    class="form-select @error('payment_mode') is-invalid @enderror"
                                    required>

                                    @php
                                        $selectedMode = old('payment_mode', 'Cash');
                                    @endphp

                                    <option value="Cash" {{ $selectedMode === 'Cash' ? 'selected' : '' }}>
                                        Cash
                                    </option>

                                    <option value="UPI" {{ $selectedMode === 'UPI' ? 'selected' : '' }}>
                                        UPI
                                    </option>

                                    <option value="Bank" {{ $selectedMode === 'Bank' ? 'selected' : '' }}>
                                        Bank
                                    </option>

                                    <option value="Cheque" {{ $selectedMode === 'Cheque' ? 'selected' : '' }}>
                                        Cheque
                                    </option>

                                    <option value="NEFT" {{ $selectedMode === 'NEFT' ? 'selected' : '' }}>
                                        NEFT
                                    </option>

                                    <option value="RTGS" {{ $selectedMode === 'RTGS' ? 'selected' : '' }}>
                                        RTGS
                                    </option>

                                </select>

                                @error('payment_mode')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <div class="row g-3 mt-1">

                            <div class="col-md-6">

                                <label class="form-label" id="transactionLabel">
                                    Transaction / Reference No.
                                </label>

                                <input
                                    type="text"
                                    name="transaction_no"
                                    id="transactionNo"
                                    class="form-control @error('transaction_no') is-invalid @enderror"
                                    value="{{ old('transaction_no') }}"
                                    maxlength="100"
                                    placeholder="Required for non-cash payments">

                                @error('transaction_no')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">
                                    Remarks
                                </label>

                                <input
                                    type="text"
                                    name="remarks"
                                    class="form-control @error('remarks') is-invalid @enderror"
                                    value="{{ old('remarks') }}"
                                    maxlength="500"
                                    placeholder="Optional remarks">

                                @error('remarks')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <div class="alert alert-info mt-4 mb-0">

                            <div class="row align-items-center">

                                <div class="col-md-8">
                                    <strong>Automatic EMI Allocation</strong>
                                    <div class="small">
                                        The amount received will be automatically adjusted
                                        against the oldest unpaid/part-paid EMI first and
                                        will continue to subsequent EMIs until the amount
                                        is fully allocated.
                                    </div>
                                </div>

                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <strong>Amount to Allocate:</strong>
                                    <span id="allocationAmount">₹ 0.00</span>
                                </div>

                            </div>

                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a
                                href="{{ route('smartcollection.index') }}"
                                class="btn btn-outline-secondary btn-lg">

                                <i class="fa fa-times"></i>
                                Clear

                            </a>

                            <button
                                type="submit"
                                id="saveCollectionButton"
                                class="btn btn-success btn-lg">

                                <i class="fa fa-save"></i>
                                Save Collection

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        @else

            <div class="alert alert-success mt-4">
                <h5 class="mb-1">
                    <i class="fa fa-check-circle"></i>
                    Loan Fully Paid / Closed
                </h5>

                <div>
                    No collection is currently due against this loan.
                </div>
            </div>

        @endif

    @elseif(request()->filled('search'))

        <div class="alert alert-danger shadow-sm mt-4">

            <h5 class="mb-1">
                <i class="fa fa-exclamation-triangle"></i>
                Loan not found
            </h5>

            <div>
                No loan was found for
                <strong>{{ request('search') }}</strong>.
                Please check the Loan No., Customer Name or Mobile Number and try again.
            </div>

        </div>

    @else

        <div class="card shadow-sm">

            <div class="card-body text-center py-5">

                <i class="fa fa-search fa-3x text-muted mb-3"></i>

                <h4>Search Loan Account</h4>

                <p class="text-muted mb-0">
                    Enter Loan No., Customer Name or Mobile Number above
                    to start collection.
                </p>

            </div>

        </div>

    @endif

</div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const paymentMode = document.getElementById('paymentMode');
    const transactionNo = document.getElementById('transactionNo');
    const transactionLabel = document.getElementById('transactionLabel');
    const amountInput = document.getElementById('collectionAmount');
    const allocationAmount = document.getElementById('allocationAmount');
    const form = document.getElementById('smartCollectionForm');
    const saveButton = document.getElementById('saveCollectionButton');

    function updateTransactionRequirement() {

        if (!paymentMode || !transactionNo || !transactionLabel) {
            return;
        }

        const nonCash = paymentMode.value !== 'Cash';

        transactionNo.required = nonCash;

        transactionLabel.innerHTML = nonCash
            ? 'Transaction / Reference No. <span class="text-danger">*</span>'
            : 'Transaction / Reference No.';

        transactionNo.placeholder = nonCash
            ? 'Enter transaction/reference number'
            : 'Optional for cash payment';
    }

    function updateAllocationAmount() {

        if (!amountInput || !allocationAmount) {
            return;
        }

        const amount = parseFloat(amountInput.value || 0);

        allocationAmount.textContent = '₹ ' + amount.toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    if (paymentMode) {
        paymentMode.addEventListener('change', updateTransactionRequirement);
        updateTransactionRequirement();
    }

    if (amountInput) {
        amountInput.addEventListener('input', updateAllocationAmount);
        updateAllocationAmount();
    }

    if (form && saveButton) {

        form.addEventListener('submit', function () {

            if (!form.checkValidity()) {
                return;
            }

            saveButton.disabled = true;

            saveButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
        });
    }

});
</script>

@endpush