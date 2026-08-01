@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('collections.store') }}">

@csrf

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>
<i class="fa fa-money-bill-wave"></i>
Receive EMI Payment
</h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 mb-3">

<label>Receipt No</label>

<input
type="text"
name="receipt_no"
class="form-control"
value="{{ $receiptNo }}"
readonly>

</div>

<div class="col-md-4 mb-3">

<label>Collection Date</label>

<input
type="date"
name="collection_date"
class="form-control"
value="{{ date('Y-m-d') }}">

</div>

<div class="col-md-4 mb-3">

<label>Payment Mode</label>

<select
name="payment_mode"
class="form-control">

<option>Cash</option>
<option>UPI</option>
<option>Bank</option>
<option>Cheque</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Loan</label>

<select
name="loan_id"
class="form-control"
id="loan">

<option value="">Select Loan</option>

@foreach($loans as $loan)

<option value="{{ $loan->id }}">

{{ $loan->loan_no }}
-
{{ $loan->customer->customer_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-6 mb-3">

<label>Pending EMI</label>

<select
name="emi_schedule_id"
class="form-control">

@foreach(\App\Models\EmiSchedule::where('status','Pending')->get() as $emi)

<option value="{{ $emi->id }}">

{{ $emi->loan->loan_no }}
-
EMI {{ $emi->emi_no }}
-
₹ {{ number_format($emi->balance_amount,2) }}

</option>

@endforeach

</select>

</div>

<div class="col-md-4">

<label>Amount</label>

<input
type="number"
step="0.01"
name="amount"
class="form-control">

</div>

<div class="col-md-4">

<label>Transaction No</label>

<input
type="text"
name="transaction_no"
class="form-control">

</div>

<div class="col-md-4">

<label>Remarks</label>

<input
type="text"
name="remarks"
class="form-control">

</div>

</div>

</div>

<div class="card-footer text-end">

<button
class="btn btn-primary">

Save Collection

</button>

</div>

</div>

</form>

@endsection