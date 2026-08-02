@extends('layouts.app')

@section('content')

<div class="container">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>

<i class="fa fa-credit-card"></i>

Online EMI Payment

</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="35%">Loan No</th>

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

<th>Amount</th>

<td>

<h3 class="text-success">

₹ {{ number_format($amount,2) }}

</h3>

</td>

</tr>

</table>

<div class="text-center">

<button

id="rzp-button"

class="btn btn-primary btn-lg">

<i class="fa fa-credit-card"></i>

Pay Now

</button>

</div>

</div>

</div>

</div>

</div>

</div>

<form

id="payment-form"

method="POST"

action="{{ route('razorpay.verify') }}">

@csrf

<input type="hidden"

name="loan_id"

value="{{ $loan->id }}">

<input type="hidden"

name="amount"

value="{{ $amount }}">

<input type="hidden"

name="razorpay_order_id"

id="razorpay_order_id">

<input type="hidden"

name="razorpay_payment_id"

id="razorpay_payment_id">

<input type="hidden"

name="razorpay_signature"

id="razorpay_signature">

</form>

@endsection
@push('scripts')

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>

var options = {

key: "{{ $checkout['key'] }}",

amount: "{{ $checkout['amount'] }}",

currency: "{{ $checkout['currency'] }}",

name: "{{ $checkout['name'] }}",

description: "{{ $checkout['description'] }}",

order_id: "{{ $checkout['order_id'] }}",

prefill: {

name: "{{ $checkout['prefill']['name'] }}",

contact: "{{ $checkout['prefill']['contact'] }}",

email: "{{ $checkout['prefill']['email'] }}"

},

theme: {

color: "{{ $checkout['theme']['color'] }}"

},

handler: function(response){

document.getElementById('razorpay_order_id').value

= response.razorpay_order_id;

document.getElementById('razorpay_payment_id').value

= response.razorpay_payment_id;

document.getElementById('razorpay_signature').value

= response.razorpay_signature;

document.getElementById('payment-form').submit();

}

};

var rzp = new Razorpay(options);

document.getElementById('rzp-button')

.onclick = function(e){

rzp.open();

e.preventDefault();

};

</script>

@endpush