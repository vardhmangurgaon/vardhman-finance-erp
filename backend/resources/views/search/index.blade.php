@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>

                <i class="fa fa-search"></i>

                Global Search

            </h3>

        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('search') }}">

                <div class="row">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control form-control-lg"
                            placeholder="Customer / Loan / Mobile / Receipt">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary btn-lg w-100">

                            <i class="fa fa-search"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

@if(!empty($search))

<!-- CUSTOMERS -->

<div class="card shadow mt-4">

<div class="card-header bg-success text-white">

Customers

</div>

<div class="card-body p-0">

<table class="table table-bordered table-striped mb-0">

<thead>

<tr>

<th>Code</th>

<th>Name</th>

<th>Mobile</th>

<th width="120">Action</th>

</tr>

</thead>

<tbody>

@forelse($result['customers'] as $customer)

<tr>

<td>{{ $customer->customer_code }}</td>

<td>{{ $customer->customer_name }}</td>

<td>{{ $customer->mobile }}</td>

<td>

<a href="{{ route('customers.profile',$customer->id) }}"
class="btn btn-primary btn-sm">

Open

</a>

</td>

</tr>

@empty

<tr>

<td colspan="4" class="text-center">

No Customer Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

<!-- LOANS -->

<div class="card shadow mt-4">

<div class="card-header bg-warning">

Loans

</div>

<div class="card-body p-0">

<table class="table table-bordered table-striped mb-0">

<thead>

<tr>

<th>Loan</th>

<th>Customer</th>

<th>Status</th>

<th width="140">Action</th>

</tr>

</thead>

<tbody>

@forelse($result['loans'] as $loan)

<tr>

<td>{{ $loan->loan_no }}</td>

<td>{{ optional($loan->customer)->customer_name }}</td>

<td>{{ $loan->status }}</td>

<td>

<a href="{{ route('loanledger.index',['search'=>$loan->loan_no]) }}"
class="btn btn-success btn-sm">

Ledger

</a>

</td>

</tr>

@empty

<tr>

<td colspan="4" class="text-center">

No Loan Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

<!-- RECEIPTS -->

<div class="card shadow mt-4">

<div class="card-header bg-info text-white">

Receipts

</div>

<div class="card-body p-0">

<table class="table table-bordered table-striped mb-0">

<thead>

<tr>

<th>Date</th>

<th>Receipt</th>

<th>Customer</th>

<th>Amount</th>

<th width="120">Action</th>

</tr>

</thead>

<tbody>

@forelse($result['collections'] as $receipt)

<tr>

<td>

{{ $receipt->collection_date->format('d-m-Y') }}

</td>

<td>

{{ $receipt->receipt_no }}

</td>

<td>

{{ optional($receipt->loan->customer)->customer_name }}

</td>

<td class="text-end">

{{ number_format($receipt->amount,2) }}

</td>

<td>

<a href="{{ route('receipts.index') }}"
class="btn btn-info btn-sm">

View

</a>

</td>

</tr>

@empty

<tr>

<td colspan="5"
class="text-center">

No Receipt Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endif

</div>

@endsection