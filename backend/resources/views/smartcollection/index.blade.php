@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>

<i class="fa fa-bolt"></i>

Smart Collection

</h3>

</div>

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="loan_no"
class="form-control form-control-lg"
placeholder="Enter Loan Number (Example: LN000001)"
value="{{ request('loan_no') }}"
required>

</div>

<div class="col-md-2">

<button class="btn btn-primary btn-lg w-100">

<i class="fa fa-search"></i>

Search

</button>

</div>

</div>

</form>

@if($loan)

<hr>

<div class="row">

<div class="col-md-6">

<table class="table table-bordered">

<tr>
<th>Loan No</th>
<td>{{ $loan->loan_no }}</td>
</tr>

<tr>
<th>Customer</th>
<td>{{ $loan->customer->customer_name }}</td>
</tr>

<tr>
<th>Mobile</th>
<td>{{ $loan->customer->mobile }}</td>
</tr>

<tr>
<th>Finance Amount</th>
<td>₹ {{ number_format($loan->finance_amount,2) }}</td>
</tr>

<tr>
<th>EMI</th>
<td>₹ {{ number_format($loan->emi,2) }}</td>
</tr>

<tr>
<th>Status</th>
<td>{{ $loan->status }}</td>
</tr>

</table>

</div>

<div class="col-md-6">

<h5>Pending EMI</h5>

<table class="table table-striped">

<thead>

<tr>

<th>EMI</th>

<th>Due Date</th>

<th>Balance</th>

</tr>

</thead>

<tbody>

@foreach($loan->emiSchedules as $emi)

<tr>

<td>{{ $emi->emi_no }}</td>

<td>{{ $emi->due_date->format('d-m-Y') }}</td>

<td>

₹ {{ number_format($emi->balance_amount,2) }}

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endif

</div>

</div>

</div>

@endsection