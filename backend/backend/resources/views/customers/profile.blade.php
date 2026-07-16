@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white d-flex justify-content-between">

<h3>

<i class="fa fa-user"></i>

Customer 360° Profile

</h3>

<a href="{{ route('customers.index') }}" class="btn btn-light">

Back

</a>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-3 text-center">

@if($customer->photo)

<img src="{{ asset('storage/'.$customer->photo) }}"
class="img-fluid rounded border"
style="max-height:220px;">

@else

<img src="https://via.placeholder.com/200x220?text=No+Photo"
class="img-fluid rounded border">

@endif

</div>

<div class="col-md-9">

<table class="table table-bordered">

<tr>

<th width="25%">Customer Code</th>

<td>{{ $customer->customer_code }}</td>

</tr>

<tr>

<th>Name</th>

<td>{{ $customer->customer_name }}</td>

</tr>

<tr>

<th>Father Name</th>

<td>{{ $customer->father_name }}</td>

</tr>

<tr>

<th>Mobile</th>

<td>{{ $customer->mobile }}</td>

</tr>

<tr>

<th>Aadhaar</th>

<td>{{ $customer->aadhaar }}</td>

</tr>

<tr>

<th>PAN</th>

<td>{{ $customer->pan }}</td>

</tr>

<tr>

<th>Address</th>

<td>{{ $customer->address }}</td>

</tr>

<tr>

<th>Status</th>

<td>

@if($customer->active)

<span class="badge bg-success">

Active

</span>

@else

<span class="badge bg-danger">

Inactive

</span>

@endif

</td>

</tr>

</table>

</div>

</div>

<hr>

<h4 class="mt-4">

Loan Details

</h4>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>Loan No</th>

<th>Finance</th>

<th>Interest</th>

<th>Tenure</th>

<th>EMI</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($customer->loans as $loan)

<tr>

<td>{{ $loan->loan_no }}</td>

<td>₹ {{ number_format($loan->finance_amount,2) }}</td>

<td>{{ $loan->interest_rate }}%</td>

<td>{{ $loan->tenure }}</td>

<td>₹ {{ number_format($loan->emi,2) }}</td>

<td>{{ $loan->status }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>
<hr>

<h4 class="mt-4">
    <i class="fa fa-car"></i>
    Vehicle Details
</h4>

<div class="table-responsive">

<table class="table table-bordered table-hover">

    <thead class="table-success">

        <tr>

            <th>Vehicle Code</th>
            <th>Company</th>
            <th>Model</th>
            <th>Registration No</th>
            <th>Chassis No</th>
            <th>Status</th>

        </tr>

    </thead>

    <tbody>

    @forelse($customer->vehicles as $vehicle)

        <tr>

            <td>{{ $vehicle->vehicle_code }}</td>

            <td>{{ $vehicle->company }}</td>

            <td>{{ $vehicle->model }}</td>

            <td>{{ $vehicle->registration_no }}</td>

            <td>{{ $vehicle->chassis_no }}</td>

            <td>{{ $vehicle->status }}</td>

        </tr>

    @empty

        <tr>

            <td colspan="6" class="text-center">

                No Vehicle Found

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

</div>

<hr>

<h4 class="mt-4">
    <i class="fa fa-user-shield"></i>
    Guarantor Details
</h4>

<div class="table-responsive">

<table class="table table-bordered table-hover">

    <thead class="table-warning">

        <tr>

            <th>Guarantor</th>
            <th>Mobile</th>
            <th>Relation</th>
            <th>Occupation</th>
            <th>Income</th>

        </tr>

    </thead>

    <tbody>

    @php
        $guarantorFound = false;
    @endphp

    @foreach($customer->loans as $loan)

        @foreach($loan->guarantors as $guarantor)

        @php
            $guarantorFound = true;
        @endphp

        <tr>

            <td>{{ $guarantor->guarantor_name }}</td>

            <td>{{ $guarantor->mobile }}</td>

            <td>{{ $guarantor->relation }}</td>

            <td>{{ $guarantor->occupation }}</td>

            <td>₹ {{ number_format($guarantor->monthly_income,2) }}</td>

        </tr>

        @endforeach

    @endforeach

    @if(!$guarantorFound)

        <tr>

            <td colspan="5" class="text-center">

                No Guarantor Found

            </td>

        </tr>

    @endif

    </tbody>

</table>

</div>

<hr>

<h4 class="mt-4">
    <i class="fa fa-calendar"></i>
    EMI Summary
</h4>

<div class="row">

<div class="col-md-4">

<div class="card border-warning shadow">

<div class="card-body text-center">

<h5>Pending EMI</h5>

<h2>

{{ $customer->loans->sum(function($loan){
    return $loan->emiSchedules->where('status','Pending')->count();
}) }}

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-success shadow">

<div class="card-body text-center">

<h5>Paid EMI</h5>

<h2>

{{ $customer->loans->sum(function($loan){
    return $loan->emiSchedules->where('status','Paid')->count();
}) }}

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-primary shadow">

<div class="card-body text-center">

<h5>Total Loans</h5>

<h2>

{{ $customer->loans->count() }}

</h2>

</div>

</div>

</div>

</div>
<hr>

<h4 class="mt-4">
    <i class="fa fa-money-bill-wave"></i>
    Collection History
</h4>

<div class="table-responsive">

<table class="table table-bordered table-hover">

    <thead class="table-info">

        <tr>

            <th>Receipt No</th>
            <th>Date</th>
            <th>Loan No</th>
            <th>Amount</th>
            <th>Payment Mode</th>

        </tr>

    </thead>

    <tbody>

    @php
        $totalCollection = 0;
        $totalOutstanding = 0;
        $collectionFound = false;
    @endphp

    @foreach($customer->loans as $loan)

        @php
            $totalOutstanding += $loan->emiSchedules->sum('balance_amount');
        @endphp

        @foreach($loan->collections as $collection)

        @php
            $collectionFound = true;
            $totalCollection += $collection->amount;
        @endphp

        <tr>

            <td>{{ $collection->receipt_no }}</td>

            <td>{{ date('d-m-Y', strtotime($collection->collection_date)) }}</td>

            <td>{{ $loan->loan_no }}</td>

            <td>
                ₹ {{ number_format($collection->amount,2) }}
            </td>

            <td>{{ $collection->payment_mode }}</td>

        </tr>

        @endforeach

    @endforeach

    @if(!$collectionFound)

        <tr>

            <td colspan="5" class="text-center">

                No Collection History Available

            </td>

        </tr>

    @endif

    </tbody>

</table>

</div>

<hr>

<div class="row">

    <div class="col-md-4">

        <div class="card bg-success text-white shadow">

            <div class="card-body text-center">

                <h5>Total Collection</h5>

                <h2>

                    ₹ {{ number_format($totalCollection,2) }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-danger text-white shadow">

            <div class="card-body text-center">

                <h5>Outstanding Balance</h5>

                <h2>

                    ₹ {{ number_format($totalOutstanding,2) }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-primary text-white shadow">

            <div class="card-body text-center">

                <h5>Customer Statement</h5>

                <button
                    class="btn btn-light mt-2"
                    onclick="window.print()">

                    <i class="fa fa-print"></i>

                    Print Statement

                </button>

            </div>

        </div>

    </div>

</div>

</div>

</div>

</div>

@endsection