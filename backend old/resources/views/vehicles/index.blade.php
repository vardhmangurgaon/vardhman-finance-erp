@extends('layouts.app')

@section('content')

<div class="row mb-3">

    <div class="col-md-4">

        <div class="card bg-primary text-white">

            <div class="card-body">

                <h6>Total Vehicles</h6>

                <h2>{{ $vehicles->count() }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-success text-white">

            <div class="card-body">

                <h6>Active Vehicles</h6>

                <h2>{{ $vehicles->where('status','Active')->count() }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-warning">

            <div class="card-body">

                <h6>Inactive Vehicles</h6>

                <h2>{{ $vehicles->where('status','Inactive')->count() }}</h2>

            </div>

        </div>

    </div>

</div>

<div class="card shadow">

<div class="card-header bg-primary text-white">

<div class="d-flex justify-content-between">

<h4>

Vehicle Master

</h4>

<a href="{{ route('vehicles.create') }}" class="btn btn-light">

<i class="fa fa-plus"></i>

New Vehicle

</a>

</div>

</div>

<div class="card-body">

<input
type="text"
id="searchVehicle"
class="form-control mb-3"
placeholder="Search Vehicle...">

<table class="table table-bordered table-hover" id="vehicleTable">

<thead class="table-primary">

<tr>

<th>Vehicle Code</th>

<th>Customer</th>

<th>Loan</th>

<th>Company</th>

<th>Model</th>

<th>Registration</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@forelse($vehicles as $vehicle)

<tr>

<td>{{ $vehicle->vehicle_code }}</td>

<td>{{ optional($vehicle->customer)->customer_name }}</td>

<td>{{ optional($vehicle->loan)->loan_no }}</td>

<td>{{ $vehicle->company }}</td>

<td>{{ $vehicle->model }}</td>

<td>{{ $vehicle->registration_no }}</td>

<td>

@if($vehicle->status=="Active")

<span class="badge bg-success">

Active

</span>

@else

<span class="badge bg-secondary">

Inactive

</span>

@endif

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center">

No Vehicle Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

<script>

document.getElementById("searchVehicle").addEventListener("keyup",function(){

let value=this.value.toLowerCase();

let rows=document.querySelectorAll("#vehicleTable tbody tr");

rows.forEach(function(row){

row.style.display=row.innerText.toLowerCase().includes(value) ? "" : "none";

});

});

</script>

@endsection