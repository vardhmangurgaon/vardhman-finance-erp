@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-primary text-white d-flex justify-content-between">

        <h4>
            <i class="fa fa-truck"></i>
            Vehicle Master
        </h4>

        <a href="{{ route('vehicles.create') }}" class="btn btn-light">
            <i class="fa fa-plus"></i> New Vehicle
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

            <tr>

                <th>Vehicle Code</th>
                <th>Customer</th>
                <th>Loan No</th>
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
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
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

@endsection
