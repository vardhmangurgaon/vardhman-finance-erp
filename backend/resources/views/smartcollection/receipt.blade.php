\
@extends('layouts.app')

@section('content')
<div class="container">

<div class="d-print-none mb-3">
    <a href="{{ url()->previous() }}" class="btn btn-secondary">
        <i class="fa fa-arrow-left"></i> Back
    </a>

    <button onclick="window.print()" class="btn btn-primary">
        <i class="fa fa-print"></i> Print Receipt
    </button>
</div>

<div class="card shadow" id="receipt">

    <div class="card-header text-center">
        <h3 class="mb-1">{{ config('app.name','Vardhman Finance ERP') }}</h3>
        <h5 class="mb-0">COLLECTION RECEIPT</h5>
    </div>

    <div class="card-body">

        <div class="row mb-3">
            <div class="col-6">
                <strong>Receipt No :</strong>
                {{ $collection->receipt_no }}
            </div>
            <div class="col-6 text-end">
                <strong>Date :</strong>
                {{ optional($collection->collection_date)->format('d-m-Y') }}
            </div>
        </div>

        <table class="table table-bordered">
            <tr>
                <th width="30%">Customer</th>
                <td>{{ $collection->loan->customer->customer_name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Mobile</th>
                <td>{{ $collection->loan->customer->mobile ?? '-' }}</td>
            </tr>
            <tr>
                <th>Loan No.</th>
                <td>{{ $collection->loan->loan_no }}</td>
            </tr>
            <tr>
                <th>Amount Received</th>
                <td>₹ {{ number_format($collection->amount,2) }}</td>
            </tr>
            <tr>
                <th>Payment Mode</th>
                <td>{{ $collection->payment_mode }}</td>
            </tr>
            <tr>
                <th>Transaction No.</th>
                <td>{{ $collection->transaction_no ?: '-' }}</td>
            </tr>
            <tr>
                <th>Remarks</th>
                <td>{{ $collection->remarks ?: '-' }}</td>
            </tr>
        </table>

        <h5 class="mt-4">EMI Allocation</h5>

        <table class="table table-bordered">
            <thead class="table-light">
            <tr>
                <th>EMI No.</th>
                <th>Due Date</th>
                <th class="text-end">Allocated Amount</th>
            </tr>
            </thead>
            <tbody>
            @forelse($collection->allocations as $allocation)
                <tr>
                    <td>{{ $allocation->emiSchedule->emi_no }}</td>
                    <td>{{ optional($allocation->emiSchedule->due_date)->format('d-m-Y') }}</td>
                    <td class="text-end">
                        ₹ {{ number_format($allocation->allocated_amount,2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">
                        No allocation records found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-6 text-center">
                _______________________<br>
                Customer Signature
            </div>

            <div class="col-6 text-center">
                _______________________<br>
                Authorized Signatory
            </div>
        </div>

    </div>
</div>

</div>
@endsection

@push('styles')
<style>
@media print{
    .d-print-none{
        display:none!important;
    }
    body{
        background:#fff;
    }
    .card{
        border:none!important;
        box-shadow:none!important;
    }
}
</style>
@endpush