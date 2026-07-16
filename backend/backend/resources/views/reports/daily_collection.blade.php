@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white d-flex justify-content-between">

<h3>

<i class="fa fa-calendar-day"></i>

Daily Collection Report

</h3>

<div>

<button onclick="window.print()" class="btn btn-light">

<i class="fa fa-print"></i>

Print

</button>

</div>

</div>

<div class="card-body">

@if($collections->count())

@php

$total=0;

@endphp

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Receipt</th>

<th>Date</th>

<th>Loan No</th>

<th>Customer</th>

<th>Amount</th>

<th>Payment</th>

</tr>

</thead>

<tbody>

@foreach($collections as $row)

@php
$total+=$row->amount;
@endphp

<tr>

<td>{{ $row->receipt_no }}</td>

<td>{{ date('d-m-Y',strtotime($row->collection_date)) }}</td>

<td>{{ $row->loan->loan_no }}</td>

<td>{{ $row->loan->customer->customer_name }}</td>

<td>₹ {{ number_format($row->amount,2) }}</td>

<td>{{ $row->payment_mode }}</td>

</tr>

@endforeach

</tbody>

<tfoot>

<tr>

<th colspan="4" class="text-end">

TOTAL COLLECTION

</th>

<th>

₹ {{ number_format($total,2) }}

</th>

<th></th>

</tr>

</tfoot>

</table>

</div>

@else

<div class="alert alert-warning">

No Collection Found Today.

</div>

@endif

</div>

</div>

</div>

@endsection