@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h3>
                <i class="fa fa-user-shield"></i>
                Guarantor Master
            </h3>

            <a href="{{ route('guarantors.create') }}"
               class="btn btn-light">

                <i class="fa fa-plus"></i>

                New Guarantor

            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-primary">

            <tr>

                <th>Code</th>

                <th>Guarantor</th>

                <th>Customer</th>

                <th>Loan</th>

                <th>Mobile</th>

                <th>Status</th>

            </tr>

            </thead>

            <tbody>

            @forelse($guarantors as $g)

            <tr>

                <td>{{ $g->guarantor_code }}</td>

                <td>{{ $g->guarantor_name }}</td>

                <td>{{ $g->customer->customer_name }}</td>

                <td>{{ optional($g->loan)->loan_no }}</td>

                <td>{{ $g->mobile }}</td>

                <td>

                    <span class="badge bg-success">

                        {{ $g->status }}

                    </span>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6" class="text-center">

                    No Guarantor Found

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection