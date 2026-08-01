@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="row mb-4">

<div class="col-md-12">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>

<i class="fa fa-chart-bar"></i>

REPORT CENTER

</h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 mb-4">

<a href="{{ route('reports.daily') }}" class="text-decoration-none">

<div class="card border-primary h-100">

<div class="card-body text-center">

<i class="fa fa-calendar-day fa-3x text-primary mb-3"></i>

<h4>Daily Collection</h4>

<p>Today's Collection Report</p>

</div>

</div>

</a>

</div>

<div class="col-md-4 mb-4">

<a href="{{ route('reports.monthly') }}" class="text-decoration-none">

<div class="card border-success h-100">

<div class="card-body text-center">

<i class="fa fa-calendar-alt fa-3x text-success mb-3"></i>

<h4>Monthly Collection</h4>

<p>Current Month Report</p>

</div>

</div>

</a>

</div>

<div class="col-md-4 mb-4">

<a href="{{ route('reports.outstanding') }}" class="text-decoration-none">

<div class="card border-danger h-100">

<div class="card-body text-center">

<i class="fa fa-money-bill-wave fa-3x text-danger mb-3"></i>

<h4>Outstanding Report</h4>

<p>Pending Balance</p>

</div>

</div>

</a>

</div>

<div class="col-md-4 mb-4">

<a href="{{ route('reports.emi_due') }}" class="text-decoration-none">

<div class="card border-warning h-100">

<div class="card-body text-center">

<i class="fa fa-calendar-check fa-3x text-warning mb-3"></i>

<h4>EMI Due Report</h4>

<p>Pending EMI List</p>

</div>

</div>

</a>

</div>

<div class="col-md-4 mb-4">

<a href="{{ route('reports.overdue') }}" class="text-decoration-none">

<div class="card border-dark h-100">

<div class="card-body text-center">

<i class="fa fa-exclamation-circle fa-3x text-dark mb-3"></i>

<h4>Overdue Report</h4>

<p>Late EMI List</p>

</div>

</div>

</a>

</div>

<div class="col-md-4 mb-4">

<div class="card border-info h-100">

<div class="card-body text-center">

<i class="fa fa-file-excel fa-3x text-info mb-3"></i>

<h4>Excel Export</h4>

<p>Coming Soon</p>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

@endsection