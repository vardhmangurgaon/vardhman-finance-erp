@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>

<i class="fa fa-chart-line"></i>

Report Center

</h3>

</div>

<div class="card-body">

<div class="row g-4">

<div class="col-md-4">

<div class="card border-primary">

<div class="card-body text-center">

<h6>Today's Collection</h6>

<h3 class="text-primary">

₹ {{ number_format($todayCollection,2) }}

</h3>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-success">

<div class="card-body text-center">

<h6>Monthly Collection</h6>

<h3 class="text-success">

₹ {{ number_format($monthCollection,2) }}

</h3>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-warning">

<div class="card-body text-center">

<h6>Total Loans</h6>

<h3 class="text-warning">

{{ $loanCount }}

</h3>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-info">

<div class="card-body text-center">

<h6>Total Customers</h6>

<h3 class="text-info">

{{ $customerCount }}

</h3>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-danger">

<div class="card-body text-center">

<h6>Pending EMI</h6>

<h3 class="text-danger">

{{ $pendingEmi }}

</h3>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-dark">

<div class="card-body text-center">

<h6>Overdue EMI</h6>

<h3>

{{ $overdueEmi }}

</h3>

</div>

</div>

</div>

</div>

<hr class="my-4">

<div class="row g-4">

<div class="col-md-3">

<a href="{{ route('reports.daily') }}" class="btn btn-primary w-100 py-4">

<i class="fa fa-calendar-day fa-2x mb-2"></i>

<br>

Daily Collection

</a>

</div>

<div class="col-md-3">

<a href="{{ route('reports.monthly') }}" class="btn btn-success w-100 py-4">

<i class="fa fa-calendar fa-2x mb-2"></i>

<br>

Monthly Collection

</a>

</div>

<div class="col-md-3">

<a href="{{ route('reports.customerledger') }}" class="btn btn-info w-100 py-4 text-white">

<i class="fa fa-users fa-2x mb-2"></i>

<br>

Customer Ledger

</a>

</div>

<div class="col-md-3">

<a href="{{ route('reports.loanledger') }}" class="btn btn-warning w-100 py-4">

<i class="fa fa-money-bill-wave fa-2x mb-2"></i>

<br>

Loan Ledger

</a>

</div>

<div class="col-md-3">

<a href="{{ route('reports.outstanding') }}" class="btn btn-danger w-100 py-4">

<i class="fa fa-triangle-exclamation fa-2x mb-2"></i>

<br>

Outstanding

</a>

</div>

<div class="col-md-3">

<a href="{{ route('reports.overdue') }}" class="btn btn-dark w-100 py-4">

<i class="fa fa-clock fa-2x mb-2"></i>

<br>

Overdue EMI

</a>

</div>

<div class="col-md-3">

<a href="{{ route('reports.cashbook') }}" class="btn btn-secondary w-100 py-4">

<i class="fa fa-cash-register fa-2x mb-2"></i>

<br>

Cash Book

</a>

</div>

<div class="col-md-3">

<a href="{{ route('reports.bankbook') }}" class="btn btn-primary w-100 py-4">

<i class="fa fa-building-columns fa-2x mb-2"></i>

<br>

Bank Book

</a>

</div>

</div>

</div>

</div>

</div>

@endsection