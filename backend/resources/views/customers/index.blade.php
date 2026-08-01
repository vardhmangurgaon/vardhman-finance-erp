@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white d-flex justify-content-between">

        <h4>Customer Master</h4>

        <a href="{{ route('customers.create') }}" class="btn btn-light">
            + New Customer
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>Customer Code</th>

                    <th>Name</th>

                    <th>Mobile</th>

                    <th>City</th>

                </tr>

            </thead>

            <tbody>

            @forelse($customers as $customer)

                <tr>

                    <td>{{ $customer->customer_code }}</td>

                    <td>{{ $customer->customer_name }}</td>

                    <td>{{ $customer->mobile }}</td>

                    <td>{{ $customer->city }}</td>

                </tr>

            @empty

                <tr>

                    <td colspan="4" class="text-center">

                        No Customers Found

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
